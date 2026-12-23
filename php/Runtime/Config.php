<?php

declare(strict_types=1);

namespace LumiMini\\Runtime;

use RuntimeException;

final class Config
{
    /** @param array<string, string> $apiTokens */
    private function __construct(
        public readonly string $databasePath,
        private readonly array $apiTokens,
        public readonly int $maxMessageLength,
        public readonly int $contextMessageLimit,
        public readonly ?string $inferenceBaseUrl,
        public readonly ?string $inferenceModel,
        public readonly ?string $inferenceApiKey,
        public readonly int $inferenceTimeoutSeconds,
        public readonly string $systemPrompt,
    ) {
    }

    public static function fromEnvironment(): self
    {
        $rawTokens = getenv('LUMI_API_TOKENS');
        $decoded = is_string($rawTokens) && $rawTokens !== ''
            ? json_decode($rawTokens, true, 16, JSON_THROW_ON_ERROR)
            : [];

        if (!is_array($decoded) || !array_is_list($decoded)) {
            throw new RuntimeException('LUMI_API_TOKENS must be a JSON array.');
        }

        $tokens = [];
        foreach ($decoded as $entry) {
            if (!is_array($entry) || !isset($entry['token'], $entry['user_id'])
                || !is_string($entry['token']) || strlen($entry['token']) < 32
                || !is_string($entry['user_id'])
                || !preg_match('/^[A-Za-z0-9_-]{1,64}$/D', $entry['user_id'])) {
                throw new RuntimeException('Each API token entry must contain a 32+ character token and a valid user_id.');
            }
            $tokens[hash('sha256', $entry['token'])] = $entry['user_id'];
        }

        $databasePath = getenv('LUMI_DATABASE_PATH');
        $baseUrl = self::optionalString('LUMI_INFERENCE_BASE_URL');
        $model = self::optionalString('LUMI_INFERENCE_MODEL');
        $apiKey = self::optionalString('LUMI_INFERENCE_API_KEY');
        self::validateInferenceConfiguration($baseUrl, $model, $apiKey);

        return new self(
            is_string($databasePath) && $databasePath !== '' ? $databasePath : dirname(__DIR__, 2) . '/var/lumi.sqlite',
            $tokens,
            min(self::positiveInt('LUMI_MAX_MESSAGE_LENGTH', 4000), 20000),
            min(self::positiveInt('LUMI_CONTEXT_MESSAGE_LIMIT', 8), 50),
            $baseUrl,
            $model,
            $apiKey,
            min(self::positiveInt('LUMI_INFERENCE_TIMEOUT_SECONDS', 45), 120),
            self::optionalString('LUMI_SYSTEM_PROMPT')
                ?? 'You are Lumi Mini, a helpful conversational assistant. Answer the user directly, accurately, and in the language they use. Do not claim to have tools or knowledge you do not have.',
        );
    }

    public function inferenceEnabled(): bool
    {
        return $this->inferenceBaseUrl !== null && $this->inferenceModel !== null;
    }

    public function userForBearerToken(string $token): ?string
    {
        $candidate = hash('sha256', $token);
        foreach ($this->apiTokens as $hash => $userId) {
            if (hash_equals($hash, $candidate)) {
                return $userId;
            }
        }
        return null;
    }

    private static function validateInferenceConfiguration(?string $baseUrl, ?string $model, ?string $apiKey): void
    {
        if ($baseUrl === null) {
            if ($model !== null || $apiKey !== null) {
                throw new RuntimeException('LUMI_INFERENCE_BASE_URL is required when a model or inference API key is configured.');
            }

            return;
        }

        if ($model === null) {
            throw new RuntimeException('LUMI_INFERENCE_MODEL is required when inference is configured.');
        }

        if (!filter_var($baseUrl, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('LUMI_INFERENCE_BASE_URL must be a valid absolute URL.');
        }

        $parts = parse_url($baseUrl);
        if (!is_array($parts)
            || !isset($parts['scheme'], $parts['host'])
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['query'])
            || isset($parts['fragment'])) {
            throw new RuntimeException('LUMI_INFERENCE_BASE_URL must not contain credentials, a query, or a fragment.');
        }

        $scheme = strtolower($parts['scheme']);
        $host = strtolower($parts['host']);
        if ($scheme !== 'https' && !($scheme === 'http' && in_array($host, ['localhost', '127.0.0.1', '[::1]'], true))) {
            throw new RuntimeException('LUMI_INFERENCE_BASE_URL must use HTTPS; HTTP is allowed only for loopback development hosts.');
        }
    }

    private static function optionalString(string $name): ?string
    {
        $value = getenv($name);
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }

    private static function positiveInt(string $name, int $default): int
    {
        $value = getenv($name);
        if ($value === false || $value === '') {
            return $default;
        }
        if (!ctype_digit($value) || (int) $value < 1) {
            throw new RuntimeException($name . ' must be a positive integer.');
        }
        return (int) $value;
    }
}
