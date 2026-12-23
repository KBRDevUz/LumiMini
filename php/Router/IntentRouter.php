<?php

declare(strict_types=1);

namespace LumiMini\Router;

final class IntentRouter
{
    /** @return array{intent: string, task: string} */
    public function classify(string $message): array
    {
        $normalized = strtolower(trim($message));
        if (preg_match('/^(hi|hello|hey|good morning|good afternoon|good evening)[!. ]*$/u', $normalized)) {
            return ['intent' => 'greeting', 'task' => 'respond_greeting'];
        }
        if (preg_match('/\b(help|capabilities|what can you do|how do you work)\b/u', $normalized)) {
            return ['intent' => 'capability_question', 'task' => 'explain_capabilities'];
        }
        return ['intent' => 'general_message', 'task' => 'explain_current_limit'];
    }
}
