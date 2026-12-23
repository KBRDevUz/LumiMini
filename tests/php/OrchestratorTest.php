<?php
declare(strict_types=1);
namespace LumiMini\Tests;
use LumiMini\Cognitive\Orchestrator;
use LumiMini\Inference\InferenceProvider;
use LumiMini\Router\IntentRouter;
use PHPUnit\Framework\TestCase;

final class OrchestratorTest extends TestCase
{
    public function testUsesInferenceProviderInsteadOfCannedRuleResponse(): void
    {
        $provider = new class implements InferenceProvider {
            public array $received = [];
            public function generate(array $messages): string {
                $this->received = $messages;
                return 'The capital of Uzbekistan is Tashkent.';
            }
        };
        $result = (new Orchestrator(new IntentRouter(), $provider))->respond('Where is the capital?', [
            ['role' => 'user', 'content' => 'We are discussing Uzbekistan.'],
            ['role' => 'assistant', 'content' => 'Understood.'],
        ]);
        self::assertSame('The capital of Uzbekistan is Tashkent.', $result['response']);
        self::assertSame('llama_cpp', $result['mode']);
        self::assertCount(3, $provider->received);
        self::assertSame('Where is the capital?', $provider->received[2]['content']);
    }
}
