<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Runtime\Config;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class ConfigTest extends TestCase
{
    /** @var array<string, string|false> */
    private array $originalEnvironment = [];

    protected function setUp(): void
    {
        foreach ([
            'LUMI_API_TOKENS',
            'LUMI_DATABASE_PATH',
            'LUMI_INFERENCE_BASE_URL',
            'LUMI_INFERENCE_MODEL',
            'LUMI_INFERENCE_API_KEY',
            'LUMI_INFERENCE_TIMEOUT_SECONDS',
            'LUMI_SYSTEM_PROMPT',
        ] as $name) {
            $this->originalEnvironment[$name] = getenv($name);
            putenv($name);
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->originalEnvironment as $name => $value) {
            if ($value === false) {
                putenv($name);
            } else {
                putenv($name . '=' . $value);
            }
        }
    }

    public function testAcceptsHttpsInferenceEndpoint(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=https://inference.example.com/v1');
        putenv('LUMI_INFERENCE_MODEL=test-model');

        $config = Config::fromEnvironment();

        self::assertTrue($config->inferenceEnabled());
        self::assertSame('https://inference.example.com/v1', $config->inferenceBaseUrl);
    }

    public function testAcceptsLocalHttpInferenceEndpoint(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=http://127.0.0.1:8080/v1');
        putenv('LUMI_INFERENCE_MODEL=test-model');

        self::assertTrue(Config::fromEnvironment()->inferenceEnabled());
    }

    public function testRejectsNonHttpInferenceScheme(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=ftp://inference.example.com/v1');
        putenv('LUMI_INFERENCE_MODEL=test-model');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }

    public function testRejectsCredentialsInInferenceUrl(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=https://user:password@inference.example.com/v1');
        putenv('LUMI_INFERENCE_MODEL=test-model');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }

    public function testRejectsQueryAndFragmentInInferenceUrl(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=https://inference.example.com/v1?token=secret');
        putenv('LUMI_INFERENCE_MODEL=test-model');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }

    public function testRejectsFragmentInInferenceUrl(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=https://inference.example.com/v1#fragment');
        putenv('LUMI_INFERENCE_MODEL=test-model');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }

    public function testRequiresModelWhenInferenceUrlIsConfigured(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=https://inference.example.com/v1');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }
}
