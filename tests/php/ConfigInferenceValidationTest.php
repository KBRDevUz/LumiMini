<?php

declare(strict_types=1);

namespace LumiMini\\Tests;

use LumiMini\\Runtime\\Config;
use PHPUnit\\Framework\\TestCase;
use RuntimeException;

final class ConfigInferenceValidationTest extends TestCase
{
    protected function setUp(): void
    {
        putenv('LUMI_API_TOKENS=[]');
        foreach ([
            'LUMI_INFERENCE_BASE_URL',
            'LUMI_INFERENCE_MODEL',
            'LUMI_INFERENCE_API_KEY',
            'LUMI_INFERENCE_TIMEOUT_SECONDS',
        ] as $name) {
            putenv($name);
        }
    }

    protected function tearDown(): void
    {
        foreach ([
            'LUMI_API_TOKENS',
            'LUMI_INFERENCE_BASE_URL',
            'LUMI_INFERENCE_MODEL',
            'LUMI_INFERENCE_API_KEY',
            'LUMI_INFERENCE_TIMEOUT_SECONDS',
        ] as $name) {
            putenv($name);
        }
    }

    public function testInferenceRemainsDisabledWhenNoInferenceSettingsAreProvided(): void
    {
        self::assertFalse(Config::fromEnvironment()->inferenceEnabled());
    }

    public function testAcceptsHttpsEndpointWithModelAndOptionalKey(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=https://inference.example.test/v1');
        putenv('LUMI_INFERENCE_MODEL=local-model');
        putenv('LUMI_INFERENCE_API_KEY=private-test-key');

        $config = Config::fromEnvironment();

        self::assertTrue($config->inferenceEnabled());
        self::assertSame('https://inference.example.test/v1', $config->inferenceBaseUrl);
        self::assertSame('local-model', $config->inferenceModel);
        self::assertSame('private-test-key', $config->inferenceApiKey);
    }

    public function testAllowsPlainHttpOnlyForLoopbackDevelopmentEndpoint(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=http://127.0.0.1:8080/v1');
        putenv('LUMI_INFERENCE_MODEL=local-model');

        self::assertTrue(Config::fromEnvironment()->inferenceEnabled());
    }

    public function testRejectsModelWithoutEndpoint(): void
    {
        putenv('LUMI_INFERENCE_MODEL=local-model');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }

    public function testRejectsApiKeyWithoutEndpoint(): void
    {
        putenv('LUMI_INFERENCE_API_KEY=must-not-be-ignored');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }

    public function testRejectsEndpointWithoutModel(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=https://inference.example.test/v1');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }

    public function testRejectsPlainHttpForRemoteEndpoint(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=http://inference.example.test/v1');
        putenv('LUMI_INFERENCE_MODEL=local-model');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }

    public function testRejectsNonHttpSchemes(): void
    {
        putenv('LUMI_INFERENCE_BASE_URL=ftp://inference.example.test/model');
        putenv('LUMI_INFERENCE_MODEL=local-model');

        $this->expectException(RuntimeException::class);
        Config::fromEnvironment();
    }

    public function testRejectsEndpointCredentialsAndQueryOrFragment(): void
    {
        $invalidUrls = [
            'https://user:password@inference.example.test/v1',
            'https://inference.example.test/v1?token=secret',
            'https://inference.example.test/v1#fragment',
        ];

        foreach ($invalidUrls as $url) {
            putenv('LUMI_INFERENCE_BASE_URL=' . $url);
            putenv('LUMI_INFERENCE_MODEL=local-model');

            try {
                Config::fromEnvironment();
                self::fail('Expected invalid inference URL to be rejected: ' . $url);
            } catch (RuntimeException) {
                self::assertTrue(true);
            }
        }
    }
}
