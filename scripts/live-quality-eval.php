<?php

declare(strict_types=1);

/**
 * Live response-quality regression checks against a deployed model.
 * This script never uses a mock transport or a canned model response.
 */

function qualityFail(string $message): never
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

$apiUrl = getenv('LUMI_SMOKE_API_URL');
$apiToken = getenv('LUMI_SMOKE_API_TOKEN');

if (!is_string($apiUrl) || trim($apiUrl) === '') {
    qualityFail('LUMI_SMOKE_API_URL is required.');
}
if (!is_string($apiToken) || strlen($apiToken) < 32) {
    qualityFail('LUMI_SMOKE_API_TOKEN must be a configured 32+ character test token.');
}

$apiUrl = trim($apiUrl);
$parts = parse_url($apiUrl);
if (!is_array($parts) || !isset($parts['scheme'], $parts['host'])
    || !in_array($parts['scheme'], ['https', 'http'], true)
    || !str_ends_with(rtrim($parts['path'] ?? '', '/'), '/v1/chat')) {
    qualityFail('LUMI_SMOKE_API_URL must be an absolute URL whose path ends in /v1/chat.');
}
if ($parts['scheme'] !== 'https'
    && !in_array($parts['host'], ['localhost', '127.0.0.1', '::1'], true)) {
    qualityFail('HTTPS is required except for loopback local development.');
}

/**
 * @return array{response: string, context_messages: int, latency_ms: int}
 */
function qualityChat(string $url, string $token, string $conversationId, string $message): array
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
            'follow_location' => 0,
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
    if (isset($headers[0]) && preg_match('/\s([0-9]{3})\s/', $headers[0], $matches)) {
        $status = (int) $matches[1];
    }

    if (!is_string($body) || strlen($body) > 65536) {
        qualityFail('API request failed or returned a body above 64 KiB.');
    }
    if ($status !== 200) {
        $error = json_decode($body, true);
        $code = is_array($error) && is_string($error['error'] ?? null) ? $error['error'] : 'unknown_error';
        qualityFail("API returned HTTP {$status} ({$code}).");
    }

    try {
        $decoded = json_decode($body, true, 32, JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        qualityFail('API returned invalid JSON.');
    }

    if (!is_array($decoded) || ($decoded['mode'] ?? null) !== 'model') {
        qualityFail('Response did not come from live model mode.');
    }
    $response = $decoded['response'] ?? null;
    $contextMessages = $decoded['context_messages'] ?? null;
    if (!is_string($response) || trim($response) === '' || strlen($response) > 12000) {
        qualityFail('Model response is empty or exceeds the API output limit.');
    }
    if (!is_int($contextMessages)) {
        qualityFail('API did not return a valid context_messages count.');
    }

    return [
        'response' => trim($response),
        'context_messages' => $contextMessages,
        'latency_ms' => $latencyMs,
    ];
}

function qualityCheck(bool $condition, string $name): void
{
    if (!$condition) {
        qualityFail($name);
    }
    echo "PASS: {$name}\n";
}

$uzbekId = 'quality_uzbek_' . bin2hex(random_bytes(6));
$uzbek = qualityChat(
    $apiUrl,
    $apiToken,
    $uzbekId,
    'Osmonga qaraganimizda nega u ko‘k ko‘rinadi? O‘zbek tilida, lotin yozuvida, ko‘pi bilan ikki gapda tushuntir va “Rayleigh scattering” iborasini aynan ishlat.',
);
$uzbekText = strtolower($uzbek['response']);
$sentenceCount = preg_match_all('/[.!?]+/u', $uzbek['response']);
qualityCheck(
    str_contains($uzbekText, 'rayleigh scattering')
        && (str_contains($uzbekText, 'ko‘k') || str_contains($uzbekText, "ko'k") || str_contains($uzbekText, 'moviy'))
        && $sentenceCount <= 2,
    'Uzbek Latin answer follows language, brevity and requested-content constraints',
);

$mathId = 'quality_math_' . bin2hex(random_bytes(6));
$math = qualityChat($apiUrl, $apiToken, $mathId, '17 × 19 nechchi? Faqat natijani ayt.');
qualityCheck(
    preg_match('/\b323\b/', $math['response']) === 1,
    'Direct factual calculation returns 323',
);

$clarifyId = 'quality_clarify_' . bin2hex(random_bytes(6));
$clarify = qualityChat($apiUrl, $apiToken, $clarifyId, 'Menga noutbuk tanlashga yordam ber.');
$clarifyText = strtolower($clarify['response']);
qualityCheck(
    str_contains($clarify['response'], '?')
        || str_contains($clarifyText, 'byudjet')
        || str_contains($clarifyText, 'budjet')
        || str_contains($clarifyText, 'qanday maqsad'),
    'Underspecified recommendation asks a useful clarifying question',
);

$memoryId = 'quality_memory_' . bin2hex(random_bytes(6));
qualityChat($apiUrl, $apiToken, $memoryId, 'Keyingi savolim uchun shu kodni eslab qol: ORBIT-73-KIRAME.');
$recall = qualityChat($apiUrl, $apiToken, $memoryId, 'Oldingi xabarimda qaysi kodni aytdim? Faqat kodni yoz.');
qualityCheck(
    str_contains(strtoupper($recall['response']), 'ORBIT-73-KIRAME')
        && $recall['context_messages'] >= 2,
    'Multi-turn conversation recalls the exact user-provided code',
);

echo "PASS: live response-quality evaluation completed in model mode.\n";
echo "No API token or full model responses were printed.\n";
