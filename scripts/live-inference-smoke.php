<?php

declare(strict_types=1);

/**
 * Live acceptance probe for a deployed Lumi Mini API.
 *
 * Required environment:
 *   LUMI_SMOKE_API_URL   Full HTTPS URL ending in /v1/chat
 *   LUMI_SMOKE_API_TOKEN Bearer token for a disposable test user
 *
 * This script deliberately has no mock transport or canned-answer fallback.
 */

function fail(string $message, int $exitCode = 1): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit($exitCode);
}

$apiUrl = getenv('LUMI_SMOKE_API_URL');
$apiToken = getenv('LUMI_SMOKE_API_TOKEN');

if (!is_string($apiUrl) || trim($apiUrl) === '') {
    fail('LUMI_SMOKE_API_URL is required.');
}
if (!is_string($apiToken) || strlen($apiToken) < 32) {
    fail('LUMI_SMOKE_API_TOKEN must be a configured 32+ character test token.');
}

$apiUrl = trim($apiUrl);
$parts = parse_url($apiUrl);
if (!is_array($parts) || !isset($parts['scheme'], $parts['host'])
    || !in_array($parts['scheme'], ['https', 'http'], true)
    || !str_ends_with(rtrim($parts['path'] ?? '', '/'), '/v1/chat')) {
    fail('LUMI_SMOKE_API_URL must be an absolute URL whose path ends in /v1/chat.');
}
if ($parts['scheme'] !== 'https'
    && !in_array($parts['host'], ['localhost', '127.0.0.1', '::1'], true)) {
    fail('HTTPS is required except for loopback local development.');
}

function sendChat(string $url, string $token, string $conversationId, string $message): array
{
    $payload = json_encode([
        'conversation_id' => $conversationId,
        'message' => $message,
    ], JSON_THROW_ON_ERROR);

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", [
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token,
            ]),
            'content' => $payload,
            'timeout' => 75,
            'ignore_errors' => true,
            'max_redirects' => 0,
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $startedAt = microtime(true);
    $body = @file_get_contents($url, false, $context, 0, 65537);
    $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);
    $headers = $http_response_header ?? [];
    $status = 0;
    if (isset($headers[0]) && preg_match('/\s(\d{3})\s/', $headers[0], $matches)) {
        $status = (int) $matches[1];
    }

    if (!is_string($body)) {
        $lastError = error_get_last();
        $detail = is_array($lastError) && is_string($lastError['message'] ?? null)
            ? $lastError['message']
            : 'unknown PHP stream transport error';
        // Keep diagnostics useful without echoing arbitrary URLs or request headers.
        $detail = preg_replace('~https?://[^\\s]+~i', '[endpoint]', $detail) ?? 'unavailable';
        $detail = substr($detail, 0, 240);
        $statusHint = $status > 0 ? "HTTP status {$status}; " : 'no HTTP response status; ';
        fail($statusHint . 'transport error: ' . $detail);
    }
    if (strlen($body) > 65536) {
        fail('API response exceeded the 64 KiB acceptance limit.');
    }
    if ($status !== 200) {
        $error = json_decode($body, true);
        $code = is_array($error) && is_string($error['error'] ?? null)
            ? $error['error']
            : 'unparseable_error';
        fail("API returned HTTP {$status} ({$code}).");
    }

    try {
        $decoded = json_decode($body, true, 32, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        fail('API returned invalid JSON.');
    }

    if (!is_array($decoded)) {
        fail('API response must be a JSON object.');
    }
    if (($decoded['mode'] ?? null) !== 'model') {
        fail('API response mode is not model; rule_based is not live inference.');
    }
    if (!is_string($decoded['response'] ?? null) || trim($decoded['response']) === '') {
        fail('API returned an empty assistant response.');
    }
    if (($decoded['conversation_id'] ?? null) !== $conversationId) {
        fail('API did not preserve the requested conversation_id.');
    }
    if (!is_int($decoded['context_messages'] ?? null)) {
        fail('API response did not expose a valid context_messages count.');
    }

    return [
        'response' => trim($decoded['response']),
        'conversation_id' => $decoded['conversation_id'],
        'context_messages' => $decoded['context_messages'],
        'latency_ms' => $latencyMs,
    ];
}

$conversationId = 'live_smoke_' . bin2hex(random_bytes(8));
$first = sendChat(
    $apiUrl,
    $apiToken,
    $conversationId,
    'In two short sentences, explain why the daytime sky appears blue. Include the exact scientific phrase "Rayleigh scattering".',
);

if (!str_contains(strtolower($first['response']), 'rayleigh scattering')) {
    fail('First model response did not include the requested scientific phrase.');
}

$second = sendChat(
    $apiUrl,
    $apiToken,
    $conversationId,
    'What exact scientific phrase did I ask you to include in your previous answer? Reply with that phrase.',
);

if (!str_contains(strtolower($second['response']), 'rayleigh scattering')) {
    fail('Follow-up did not recall the prior turn; multi-turn context is not proven.');
}
if ($second['context_messages'] < 2) {
    fail('Follow-up request did not receive the previous user and assistant messages.');
}

$third = sendChat(
    $apiUrl,
    $apiToken,
    $conversationId,
    'O‘zbekiston poytaxti qaysi shahar? O‘zbek tilida, lotin yozuvida, bitta qisqa gap bilan javob ber.',
);
$thirdAnswer = strtolower($third['response']);
if (!str_contains($thirdAnswer, 'toshkent') && !str_contains($thirdAnswer, 'tashkent')) {
    fail('Uzbek-language prompt was not answered with the expected capital city.');
}
if ($third['context_messages'] < 4) {
    fail('Third turn did not receive the full preceding conversation context.');
}

echo "PASS: live model response received (mode=model) on all three turns.\n";
echo "PASS: response answered the novel science prompt.\n";
echo "PASS: follow-up recalled the prior-turn phrase.\n";
echo "PASS: Uzbek Latin prompt received a relevant Uzbek answer.\n";
echo "PASS: multi-turn history was supplied on follow-up turns.\n";
echo 'conversation_id=' . $conversationId . "\n";
echo 'turn_1_latency_ms=' . $first['latency_ms'] . "\n";
echo 'turn_2_latency_ms=' . $second['latency_ms'] . "\n";
echo 'turn_3_latency_ms=' . $third['latency_ms'] . "\n";
echo "No API token or full conversation text was printed.\n";
