<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Runtime\Config;
use PHPUnit\Framework\TestCase;

final class ConfigTest extends TestCase
{
    public function testDefaultSystemPromptDefinesConversationalQuality(): void
    {
        putenv('LUMI_API_TOKENS=[]');
        putenv('LUMI_INFERENCE_BASE_URL');
        putenv('LUMI_INFERENCE_MODEL');
        putenv('LUMI_INFERENCE_API_KEY');
        putenv('LUMI_SYSTEM_PROMPT');

        $prompt = Config::fromEnvironment()->systemPrompt;

        self::assertStringContainsString('same language', strtolower($prompt));
        self::assertStringContainsString('conversation history', strtolower($prompt));
        self::assertStringContainsString('never invent', strtolower($prompt));
        self::assertStringContainsString('answer the question', strtolower($prompt));
    }
}
