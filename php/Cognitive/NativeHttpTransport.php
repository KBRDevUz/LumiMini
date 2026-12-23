<?php

declare(strict_types=1);

namespace LumiMini\Cognitive;

use RuntimeException;

final class NativeHttpTransport implements HttpTransport
{
    public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
    {
        $headerLines = [];
        foreach ($headers as $name => $value) {
            $headerLines[] = $name . ': ' . $value;
        }

        $context = stream_context_create(['http' => [
            'method' => 'POST',
            'header' => implode("\r\n", $headerLines),
            'content' => $body,
            'timeout' => $timeoutSeconds,
            'ignore_errors' => true,
        ], 'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ]]);

        $raw = @file_get_contents($url, false, $context);
        if (!is_string($raw)) {
            throw new RuntimeException('Inference endpoint could not be reached.');
        }

        $statusLine = $http_response_header[0] ?? '';
        if (!preg_match('/\s(\d{3})\s/', $statusLine, $matches)) {
            throw new RuntimeException('Inference endpoint returned an invalid HTTP status line.');
        }

        return ['status' => (int) $matches[1], 'body' => $raw];
    }
}
