<?php
declare(strict_types=1);
namespace LumiMini\Inference;

final class PythonInferenceProvider implements InferenceProvider
{
    public function __construct(private readonly string $baseUrl, private readonly string $serviceToken, private readonly int $timeoutSeconds = 45) {}

    public function generate(array $messages): string
    {
        if ($this->baseUrl === '' || strlen($this->serviceToken) < 32) {
            throw new InferenceUnavailableException('Python inference is not configured.');
        }
        $payload = json_encode(['messages' => $messages], JSON_THROW_ON_ERROR);
        $context = stream_context_create(['http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\nAccept: application/json\r\nAuthorization: Bearer {$this->serviceToken}\r\n",
            'content' => $payload,
            'timeout' => max(1, min($this->timeoutSeconds, 120)),
            'ignore_errors' => true,
        ], 'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
        $raw = @file_get_contents(rtrim($this->baseUrl, '/') . '/v1/generate', false, $context);
        if (!is_string($raw)) throw new InferenceUnavailableException('Python inference service could not be reached.');
        $status = 0;
        foreach ($http_response_header ?? [] as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $header, $m)) $status = (int) $m[1];
        }
        if ($status !== 200) throw new InferenceUnavailableException('Python inference returned HTTP ' . $status . '.');
        try { $decoded = json_decode($raw, true, 16, JSON_THROW_ON_ERROR); }
        catch (\JsonException $e) { throw new InferenceUnavailableException('Python inference returned invalid JSON.', 0, $e); }
        $answer = is_array($decoded) ? ($decoded['response'] ?? null) : null;
        if (!is_string($answer) || trim($answer) === '' || strlen($answer) > 48000) {
            throw new InferenceUnavailableException('Python inference returned an invalid response.');
        }
        return trim($answer);
    }
}
