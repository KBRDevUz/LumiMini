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
if (!is_string($apiToken) || strlen($apiToken) < 32 || preg_match('/[\r\n]/', $apiToken) === 1) {
    fail('LUMI_SMOKE_API_TOKEN must be a configured 32+ character test token.');
}

$apiUrl = trim($apiUrl);
$parts = parse_url($apiUrl);
$scheme = is_array($parts) && isset($parts['scheme']) ? strtolower($parts['scheme']) : '';
$host = is_array($parts) && isset($parts['host']) ? strtolower($parts['host']) : '';
if (!is_array($parts) || !in_array($scheme, ['https', 'http'], true)
    || !str_ends_with(rtrim($parts['path'] ?? '', '/'), '/v1/chat')) {
    fail('LUMI_SMOKE_API_URL must be an absolute URL whose path ends in /v1/chat.');
}
if ($scheme !== 'https' && !in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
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
    if (isset($headers[0]) && preg_match('/\s(\d{3})\s/', $headers[0], $matches) === 1) {
        $status = (int) $matches[1];
    }

    if (!is_string($body)) {
        fail('API request failed before a response body was received.');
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
        fail('API did not preserve the requested conversation ID.');
    }
    if (!is_int($decoded['context_messages'] ?? null)) {
        fail('API response is missing a valid context_messages count.');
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

$firstText = strtolower($first['response']);
if (!str_contains($firstText, 'rayleigh scattering') || !str_contains($firstText, 'blue')) {
    fail('First model response did not answer the sky-colour prompt with the requested scientific phrase.');
}

$second = sendChat(
    $apiUrl,
    $apiToken,
    $conversationId,
    'What exact scientific phrase did I ask you to include in your previous answer? Reply with that phrase.',
);

if (!str_contains(strtolower($second['response']), 'rayleigh scattering')) {
    fail('Follow-up did not recall the prior-turn phrase; multi-turn generation is not proven.');
}
if ($second['context_messages'] < 2) {
    fail('Follow-up request did not receive the prior user/assistant exchange in context.');
}
if ($second['conversation_id'] !== $first['conversation_id']) {
    fail('The API changed conversation IDs between the two turns.');
}

echo "PASS: live API returned mode=model on both turns.\n";
echo "PASS: first response answered the novel science prompt.\n";
echo "PASS: follow-up recalled the prior-turn phrase.\n";
echo "PASS: second request included at least two prior context messages.\n";
echo 'conversation_id=' . $conversationId . "\n";
echo 'turn_1_context_messages=' . $first['context_messages'] . "\n";
echo 'turn_2_context_messages=' . $second['context_messages'] . "\n";
echo 'turn_1_latency_ms=' . $first['latency_ms'] . "\n";
echo 'turn_2_latency_ms=' . $second['latency_ms'] . "\n";
echo "No API token or full conversation text was printed.\n";
