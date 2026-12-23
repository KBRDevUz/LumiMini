<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Cognitive\ChatModel;
use LumiMini\Cognitive\Orchestrator;
use LumiMini\Router\IntentRouter;
use PHPUnit\Framework\TestCase;

final class OrchestratorTest extends TestCase
{
    public function testGreetingIsExplicitlyRuleBasedWithoutConfiguredModel(): void
    {
        $result = (new Orchestrator(new IntentRouter()))->respond('Hello!');
        self::assertSame('greeting', $result['intent']);
        self::assertSame('rule_based', $result['mode']);
    }

    public function testDoesNotMisrepresentGeneralGenerationWhenModelIsNotConfigured(): void
    {
        $result = (new Orchestrator(new IntentRouter()))->respond('Explain quantum mechanics');
        self::assertSame('general_message', $result['intent']);
        self::assertStringContainsString('cannot yet', $result['response']);
        self::assertSame('rule_based', $result['mode']);
    }


    public function testDefaultSystemPromptRequiresNaturalLanguageAndHonestContextualAnswers(): void
    {
        $model = new class implements ChatModel {
            public array $messages = [];

            public function generate(array $messages): string
            {
                $this->messages = $messages;
                return 'A helpful answer.';
            }
        };

        (new Orchestrator(new IntentRouter(), $model))->respond('Salom, yaxshimisan?');

        self::assertSame('system', $model->messages[0]['role']);
        self::assertStringContainsString('same language', strtolower($model->messages[0]['content']));
        self::assertStringContainsString('conversation history', strtolower($model->messages[0]['content']));
        self::assertStringContainsString('never invent', strtolower($model->messages[0]['content']));
        self::assertStringContainsString('directly', strtolower($model->messages[0]['content']));
    }

    public function testConfiguredModelReceivesHistoryAndLatestMessage(): void
    {
        $model = new class implements ChatModel {
            public array $messages = [];

            public function generate(array $messages): string
            {
                $this->messages = $messages;
                return 'A generated response.';
            }
        };

        $orchestrator = new Orchestrator(new IntentRouter(), $model, 'System instruction.');
        $result = $orchestrator->respond('And what follows?', [
            ['role' => 'user', 'content' => 'Explain gravity.'],
            ['role' => 'assistant', 'content' => 'Gravity attracts masses.'],
        ]);

        self::assertSame('model', $result['mode']);
        self::assertSame('A generated response.', $result['response']);
        self::assertSame('system', $model->messages[0]['role']);
        self::assertSame('System instruction.', $model->messages[0]['content']);
        self::assertSame('Gravity attracts masses.', $model->messages[2]['content']);
        self::assertSame('And what follows?', $model->messages[3]['content']);
    }
}
