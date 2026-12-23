<?php
declare(strict_types=1);
namespace LumiMini\Cognitive;
use LumiMini\Inference\InferenceProvider;
use LumiMini\Router\IntentRouter;

final class Orchestrator
{
    public function __construct(private readonly IntentRouter $router, private readonly InferenceProvider $inference) {}

    /** @param list<array{role: string, content: string}> $history
     *  @return array{intent: string, response: string, mode: string}
     */
    public function respond(string $message, array $history = []): array
    {
        $classification = $this->router->classify($message);
        $messages = $history;
        $messages[] = ['role' => 'user', 'content' => $message];
        $response = $this->inference->generate($messages);
        return ['intent' => $classification['intent'], 'response' => $response, 'mode' => 'llama_cpp'];
    }
}
