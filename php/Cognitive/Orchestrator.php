<?php

declare(strict_types=1);

namespace LumiMini\Cognitive;

use LumiMini\Router\IntentRouter;

final class Orchestrator
{
    public function __construct(
        private readonly IntentRouter $router,
        private readonly ?ChatModel $model = null,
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
            $messages = [[
                'role' => 'system',
                'content' => 'You are Lumi Mini, a helpful, accurate conversational assistant. Answer the user directly. If uncertain, say so. Do not claim to have used tools or sources you did not use.',
            ]];
            foreach ($history as $turn) {
                if (in_array($turn['role'] ?? null, ['user', 'assistant'], true)
                    && is_string($turn['content'] ?? null)) {
                    $messages[] = ['role' => $turn['role'], 'content' => $turn['content']];
                }
            }
            $messages[] = ['role' => 'user', 'content' => $message];

            return [
                'intent' => $classification['intent'],
                'response' => $this->model->generate($messages),
                'mode' => 'openai_compatible',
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
