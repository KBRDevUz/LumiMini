<?php
declare(strict_types=1);
namespace LumiMini\Cognitive;
use LumiMini\Inference\InferenceProvider;
use LumiMini\Inference\InferenceUnavailableException;
use LumiMini\Runtime\HttpTransport;
use JsonException;

final class OpenAiCompatibleChatModel implements InferenceProvider
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $model,
        private readonly ?string $apiKey,
        private readonly int $timeoutSeconds,
        private readonly HttpTransport $transport,
    ) {}

    public function generate(array $messages): string
    {
        $headers = ['Accept' => 'application/json', 'Content-Type' => 'application/json'];
        if ($this->apiKey !== null) $headers['Authorization'] = 'Bearer ' . $this->apiKey;
        try {
            $body = json_encode(['model' => $this->model, 'messages' => $messages, 'stream' => false], JSON_THROW_ON_ERROR);
            $result = $this->transport->post(rtrim($this->baseUrl, '/') . '/chat/completions', $headers, $body, $this->timeoutSeconds);
        } catch (JsonException $error) {
            throw new InferenceUnavailableException('Unable to encode inference request.', 0, $error);
        } catch (\Throwable $error) {
            throw new InferenceUnavailableException('Inference service request failed.', 0, $error);
        }
        if ($result['status'] < 200 || $result['status'] >= 300) {
            throw new InferenceUnavailableException('Inference service returned HTTP ' . $result['status'] . '.');
        }
        if (strlen($result['body']) > 65536) throw new InferenceUnavailableException('Inference response exceeded the 64 KiB limit.');
        try { $payload = json_decode($result['body'], true, 32, JSON_THROW_ON_ERROR); }
        catch (JsonException $error) { throw new InferenceUnavailableException('Inference service returned invalid JSON.', 0, $error); }
        $answer = is_array($payload) ? ($payload['choices'][0]['message']['content'] ?? null) : null;
        if (!is_string($answer) || trim($answer) === '') throw new InferenceUnavailableException('Inference service returned no text content.');
        return trim($answer);
    }
}
