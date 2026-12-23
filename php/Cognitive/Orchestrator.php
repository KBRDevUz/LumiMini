<?php

declare(strict_types=1);

namespace LumiMini\Cognitive;

use LumiMini\Router\IntentRouter;

final class Orchestrator
{
    public function __construct(
        private readonly IntentRouter $router,
        private readonly ?ChatModel $model = null,
        private readonly string $systemPrompt = 'You are Lumi Mini, a helpful conversational assistant. Answer accurately and directly.',
    ) {
    }

    /**
     * @param list<array{role: string, content: string}> $history
     * @return array{intent: string, response: string, mode: string}
     */
    public function respond(string $message, array $history = []): array
    {
        $classification = $this->router->classify($message);

        if ($this->model !== null) {
            $messages = [['role' => 'system', 'content' => $this->systemPrompt]];
            foreach ($history as $item) {
                if (in_array($item['role'] ?? null, ['user', 'assistant'], true)
                    && is_string($item['content'] ?? null)) {
                    $messages[] = ['role' => $item['role'], 'content' => $item['content']];
                }
            }
            $messages[] = ['role' => 'user', 'content' => $message];

            return [
                'intent' => $classification['intent'],
                'response' => $this->model->generate($messages),
                'mode' => 'model',
            ];
        }

        $response = match ($classification['task']) {
            'respond_greeting' => 'Hello. I’m Lumi Mini Core, running in rule-based mode.',
            'explain_capabilities' => 'This Phase 1 core accepts authenticated messages, applies basic input and output validation, routes simple intents, and stores conversation history in SQLite. It does not yet generate neural-language responses or execute tools.',
            default => 'I received your message. This Phase 1 core uses deterministic rules, not a language model, so it cannot yet provide an open-ended generated answer. The request is stored in your conversation history.',
        };

        return [
            'intent' => $classification['intent'],
            'response' => $response,
            'mode' => 'rule_based',
        ];
    }
}
