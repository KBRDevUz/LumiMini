<?php

declare(strict_types=1);

namespace LumiMini\Cognitive;

use RuntimeException;

final class OpenAICompatibleChatModel implements ChatModel
{
    public function __construct(
        private readonly string $endpoint,
        private readonly string $model,
        private readonly ?string $apiKey = null,
        private readonly int $timeoutSeconds = 45,
        private readonly int $maxTokens = 512,
    ) {
        if (!filter_var($endpoint, FILTER_VALIDATE_URL) || !in_array(parse_url($endpoint, PHP_URL_SCHEME), ['http', 'https'], true)) {
            throw new RuntimeException('The inference endpoint must be an absolute HTTP(S) URL.');
        }
        if ($model === '') {
            throw new RuntimeException('The inference model name is required.');
        }
    }

    public function generate(array $messages): string
    {
        $headers = "Content-Type: application/json\r\nAccept: application/json\r\n";
        if ($this->apiKey !== null && $this->apiKey !== '') {
            $headers .= 'Authorization: Bearer ' . $this->apiKey . "\r\n";
        }

        $body = json_encode([
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.7,
            'max_tokens' => $this->maxTokens,
            'stream' => false,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        $context = stream_context_create(['http' => [
            'method' => 'POST',
            'header' => $headers,
            'content' => $body,
            'timeout' => $this->timeoutSeconds,
            'ignore_errors' => true,
        ], 'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ]]);

        $raw = @file_get_contents($this->endpoint, false, $context);
        if (!is_string($raw)) {
            throw new RuntimeException('Inference endpoint could not be reached.');
        }

        $statusLine = $http_response_header[0] ?? '';
        if (!preg_match('/\s(2\d\d)\s/', $statusLine)) {
            throw new RuntimeException('Inference endpoint returned an unsuccessful HTTP status.');
        }

        try {
            $data = json_decode($raw, true, 32, JSON_THROW_ON_ERROR);
        } catch (\JsonException $error) {
            throw new RuntimeException('Inference endpoint returned invalid JSON.', 0, $error);
        }

        $content = $data['choices'][0]['message']['content'] ?? null;
        if (!is_string($content) || trim($content) === '') {
            throw new RuntimeException('Inference endpoint returned no assistant text.');
        }

        return trim($content);
    }
}
