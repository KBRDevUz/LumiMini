<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Cognitive\Orchestrator;
use LumiMini\Router\IntentRouter;
use PHPUnit\Framework\TestCase;

final class OrchestratorTest extends TestCase
{
    public function testGreetingIsExplicitlyRuleBased(): void
    {
        $result = (new Orchestrator(new IntentRouter()))->respond('Hello!');
        self::assertSame('greeting', $result['intent']);
        self::assertSame('rule_based', $result['mode']);
    }

    public function testDoesNotMisrepresentGeneralGeneration(): void
    {
        $result = (new Orchestrator(new IntentRouter()))->respond('Explain quantum mechanics');
        self::assertSame('general_message', $result['intent']);
        self::assertStringContainsString('does not yet', $result['response']);
    }
}
