<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Cognitive\ChatModel;
use LumiMini\Cognitive\Orchestrator;
use LumiMini\Router\IntentRouter;
use PHPUnit\Framework\TestCase;

final class OrchestratorTest extends TestCase
{
    public function testGreetingIsExplicitlyRuleBasedWithoutModel(): void
    {
        $result = (new Orchestrator(new IntentRouter()))->respond('Hello!');
        self::assertSame('greeting', $result['intent']);
        self::assertSame('rule_based', $result['mode']);
    }

    public function testDoesNotMisrepresentGeneralGenerationWithoutModel(): void
    {
        $result = (new Orchestrator(new IntentRouter()))->respond('Explain quantum mechanics');
        self::assertSame('general_message', $result['intent']);
        self::assertStringContainsString('cannot yet', $result['response']);
        self::assertSame('rule_based', $result['mode']);
    }

    public function testUsesConfiguredModelAndConversationHistory(): void
    {
        $model = new RecordingChatModel('Quantum mechanics studies matter and energy at very small scales.');
        $orchestrator = new Orchestrator(new IntentRouter(), $model);

        $result = $orchestrator->respond('Can you give an example?', [
            ['role' => 'user', 'content' => 'Explain quantum mechanics.'],
            ['role' => 'assistant', 'content' => 'It studies the very small.'],
        ]);

        self::assertSame('openai_compatible', $result['mode']);
        self::assertSame($model->answer, $result['response']);
        self::assertSame('system', $model->messages[0]['role']);
        self::assertSame('Explain quantum mechanics.', $model->messages[1]['content']);
        self::assertSame('Can you give an example?', $model->messages[3]['content']);
    }
}

final class RecordingChatModel implements ChatModel
{
    /** @var list<array{role: string, content: string}> */
    public array $messages = [];

    public function __construct(public readonly string $answer)
    {
    }

    public function generate(array $messages): string
    {
        $this->messages = $messages;
        return $this->answer;
    }
}
