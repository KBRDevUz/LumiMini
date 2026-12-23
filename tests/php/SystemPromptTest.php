<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Cognitive\SystemPrompt;
use PHPUnit\Framework\TestCase;

final class SystemPromptTest extends TestCase
{
    public function testDefaultPromptDefinesLanguageMatchingAndConversationContext(): void
    {
        self::assertStringContainsString('Match the language and writing system', SystemPrompt::DEFAULT);
        self::assertStringContainsString('supplied conversation history', SystemPrompt::DEFAULT);
        self::assertStringContainsString('Ask at most one focused clarifying question', SystemPrompt::DEFAULT);
    }

    public function testDefaultPromptRequiresHonestyAboutToolsAndUnverifiedActions(): void
    {
        self::assertStringContainsString('Never invent facts', SystemPrompt::DEFAULT);
        self::assertStringContainsString('Never claim to have searched the web', SystemPrompt::DEFAULT);
        self::assertStringContainsString('unless that tool actually did it', SystemPrompt::DEFAULT);
    }

    public function testDefaultPromptAvoidsExposingPrivateChainOfThought(): void
    {
        self::assertStringContainsString('do not reveal private chain-of-thought', SystemPrompt::DEFAULT);
        self::assertStringContainsString('concise rationale', SystemPrompt::DEFAULT);
    }
}
