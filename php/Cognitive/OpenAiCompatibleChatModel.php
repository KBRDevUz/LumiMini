<?php

declare(strict_types=1);

namespace LumiMini\Cognitive;

use LumiMini\Runtime\HttpTransport;
use JsonException;

final class OpenAiCompatibleChatModel implements ChatModel
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $model,
        private readonly ?string $apiKey,
        private readonly int $timeoutSeconds,
        private readonly HttpTransport $transport,
    ) {
    }

    public function generate(array $messages): string
    {
        $url = rtrim($this->baseUrl, '/') . '/chat/completions';
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
        if ($this->apiKey !== null) {
            $headers['Authorization'] = 'Bearer ' . $this->apiKey;
        }

        try {
            $requestBody = json_encode([
                'model' => $this->model,
                'messages' => $messages,
                'stream' => false,
            ], JSON_THROW_ON_ERROR);
            $result = $this->transport->post($url, $headers, $requestBody, $this->timeoutSeconds);
        } catch (JsonException $error) {
            throw new InferenceException('Unable to encode inference request.', 0, $error);
        } catch (\Throwable $error) {
            throw new InferenceException('Inference service request failed.', 0, $error);
        }

        if ($result['status'] < 200 || $result['status'] >= 300) {
            throw new InferenceException('Inference service returned HTTP ' . $result['status'] . '.');
        }
        if (strlen($result['body']) > 65536) {
            throw new InferenceException('Inference response exceeded the 64 KiB limit.');
        }

        try {
            $payload = json_decode($result['body'], true, 32, JSON_THROW_ON_ERROR);
        } catch (JsonException $error) {
            throw new InferenceException('Inference service returned invalid JSON.', 0, $error);
        }

        if (!is_array($payload)) {
            throw new InferenceException('Inference service returned an unexpected JSON structure.');
        }

        $response = $payload['choices'][0]['message']['content'] ?? null;
        if (!is_string($response) || trim($response) === '') {
            throw new InferenceException('Inference service returned no text content.');
        }

        return trim($response);
    }
}
