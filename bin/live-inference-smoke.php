<?php

declare(strict_types=1);

/**
 * Live end-to-end acceptance check for a deployed Lumi Mini API.
 *
 * This intentionally calls the real application endpoint. It does not use a
 * fake transport or mock model. The API must return mode=model on both turns.
 */

function fail(string $message, int $exitCode = 1): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit($exitCode);
}

$apiUrl = getenv('LUMI_LIVE_API_URL');
$apiToken = getenv('LUMI_LIVE_API_TOKEN');
$timeoutValue = getenv('LUMI_LIVE_TIMEOUT_SECONDS');

if (!is_string($apiUrl) || trim($apiUrl) === '' || !is_string($apiToken) || trim($apiToken) === '') {
    fail('BLOCKED: set LUMI_LIVE_API_URL and LUMI_LIVE_API_TOKEN; no request was sent.', 2);
}

$apiUrl = trim($apiUrl);
$apiToken = trim($apiToken);
$urlParts = parse_url($apiUrl);
if (!filter_var($apiUrl, FILTER_VALIDATE_URL) || !is_array($urlParts)
    || !isset($urlParts['scheme'], $urlParts['host'])
    || !in_array(strtolower($urlParts['scheme']), ['https', 'http'], true)
    || (strtolower($urlParts['scheme']) !== 'https'
        && !in_array(strtolower($urlParts['host']), ['localhost', '127.0.0.1', '::1'], true))) {
    fail('LUMI_LIVE_API_URL must be HTTPS (HTTP is allowed only for localhost).', 2);
}
if (strlen($apiToken) < 32 || preg_match('/[\r\n]/', $apiToken) === 1) {
    fail('LUMI_LIVE_API_TOKEN must be a valid 32+ character bearer token.', 2);
}

$timeout = 60;
if (is_string($timeoutValue) && $timeoutValue !== '') {
    if (!ctype_digit($timeoutValue) || (int) $timeoutValue < 1 || (int) $timeoutValue > 120) {
        fail('LUMI_LIVE_TIMEOUT_SECONDS must be an integer from 1 to 120.', 2);
    }
    $timeout = (int) $timeoutValue;
}

function sendChat(string $url, string $token, string $conversationId, string $message, int $timeout): array
{
    try {
        $payload = json_encode([
            'conversation_id' => $conversationId,
            'message' => $message,
        ], JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        fail('Could not encode the smoke-test request.');
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", [
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token,
            ]),
            'content' => $payload,
            'timeout' => $timeout,
            'ignore_errors' => true,
            'follow_location' => 0,
            'max_redirects' => 0,
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $startedAt = hrtime(true);
    $body = @file_get_contents($url, false, $context);
    $elapsedMs = (int) round((hrtime(true) - $startedAt) / 1_000_000);
    $status = 0;
    foreach (($http_response_header ?? []) as $header) {
        if (preg_match('/^HTTP\/\S+\s+(\d{3})/i', $header, $matches) === 1) {
            $status = (int) $matches[1];
        }
    }

    if (!is_string($body)) {
        fail('Could not reach the Lumi Mini API. Check endpoint reachability and TLS.');
    }
    if ($status !== 200) {
        fail('Lumi Mini API returned HTTP ' . ($status > 0 ? $status : 'unknown') . '.');
    }

    try {
        $decoded = json_decode($body, true, 32, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        fail('Lumi Mini API returned invalid JSON.');
    }
    if (!is_array($decoded)) {
        fail('Lumi Mini API returned an unexpected response shape.');
    }

    return ['body' => $decoded, 'latency_ms' => $elapsedMs];
}

$marker = 'LUMI_LIVE_MODEL_OK';
$conversationId = 'live-smoke-' . bin2hex(random_bytes(8));
$first = sendChat(
    $apiUrl,
    $apiToken,
    $conversationId,
    'For this live model acceptance test, reply with exactly this marker and nothing else: ' . $marker,
    $timeout,
);
$firstBody = $first['body'];
if (($firstBody['mode'] ?? null) !== 'model') {
    fail('Turn 1 did not report mode=model; rule-based output is not accepted.');
}
if (!is_string($firstBody['response'] ?? null)
    || stripos($firstBody['response'], $marker) === false) {
    fail('Turn 1 did not return the requested model-generated marker.');
}

$second = sendChat(
    $apiUrl,
    $apiToken,
    $conversationId,
    'What exact marker did I ask you to return in my previous message? Reply with only that marker.',
    $timeout,
);
$secondBody = $second['body'];
if (($secondBody['mode'] ?? null) !== 'model') {
    fail('Turn 2 did not report mode=model; rule-based output is not accepted.');
}
if (!is_string($secondBody['response'] ?? null)
    || stripos($secondBody['response'], $marker) === false) {
    fail('Turn 2 did not recall the marker from the same conversation.');
}
if (!is_int($secondBody['context_messages'] ?? null) || $secondBody['context_messages'] < 2) {
    fail('Turn 2 did not receive the previous user/assistant exchange in context.');
}

fwrite(STDOUT, json_encode([
    'result' => 'PASS',
    'mode' => 'model',
    'turns' => 2,
    'multi_turn_context_messages' => $secondBody['context_messages'],
    'latency_ms' => [
        'turn_1' => $first['latency_ms'],
        'turn_2' => $second['latency_ms'],
    ],
    'conversation_id' => $conversationId,
    'response_content' => '[redacted; required marker verified]',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL);
