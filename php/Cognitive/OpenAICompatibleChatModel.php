<?php

declare(strict_types=1);

namespace LumiMini\Cognitive;

final class OpenAICompatibleChatModel implements ChatModel
{
    private readonly HttpTransport $transport;

    public function __construct(
        private readonly string $endpoint,
        private readonly string $model,
        private readonly ?string $apiKey = null,
        private readonly int $timeoutSeconds = 45,
        private readonly int $maxTokens = 512,
        ?HttpTransport $transport = null,
    ) {
        if (!filter_var($endpoint, FILTER_VALIDATE_URL) || !in_array(parse_url($endpoint, PHP_URL_SCHEME), ['http', 'https'], true)) {
            throw new InferenceException('The inference endpoint must be an absolute HTTP(S) URL.');
        }
        if ($model === '') {
            throw new InferenceException('The inference model name is required.');
        }
        $this->transport = $transport ?? new NativeHttpTransport();
    }

    public function generate(array $messages): string
    {
        $headers = [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
        if ($this->apiKey !== null && $this->apiKey !== '') {
            $headers['Authorization'] = 'Bearer ' . $this->apiKey;
        }

        $body = json_encode([
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.7,
            'max_tokens' => $this->maxTokens,
            'stream' => false,
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        try {
            $result = $this->transport->post($this->endpoint, $headers, $body, $this->timeoutSeconds);
        } catch (\Throwable $error) {
            throw new InferenceException('Inference endpoint request failed.', 0, $error);
        }
        if ($result['status'] < 200 || $result['status'] >= 300) {
            throw new InferenceException('Inference endpoint returned an unsuccessful HTTP status.');
        }

        try {
            $data = json_decode($result['body'], true, 32, JSON_THROW_ON_ERROR);
        } catch (\JsonException $error) {
            throw new InferenceException('Inference endpoint returned invalid JSON.', 0, $error);
        }

        $content = $data['choices'][0]['message']['content'] ?? null;
        if (!is_string($content) || trim($content) === '') {
            throw new InferenceException('Inference endpoint returned no assistant text.');
        }

        return trim($content);
    }
}
