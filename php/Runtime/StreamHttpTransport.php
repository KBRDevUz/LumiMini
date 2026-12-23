<?php

declare(strict_types=1);

namespace LumiMini\\Runtime;

use RuntimeException;

final class StreamHttpTransport implements HttpTransport
{
    private const MAX_RESPONSE_BYTES = 65537;

    public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
    {
        $headerLines = [];
        foreach ($headers as $name => $value) {
            $headerLines[] = $name . ': ' . $value;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", $headerLines),
                'content' => $body,
                'timeout' => $timeoutSeconds,
                'ignore_errors' => true,
                'follow_location' => 0,
                'max_redirects' => 0,
                'protocol_version' => 1.1,
            ],
        ]);

        // Read at most one byte beyond the adapter's 64 KiB response limit.
        // This prevents an untrusted/misconfigured inference endpoint from
        // forcing PHP to buffer an arbitrarily large response in memory.
        $stream = @fopen($url, 'rb', false, $context);
        $responseHeaders = $http_response_header ?? [];
        $status = 0;
        if (isset($responseHeaders[0]) && preg_match('/\\s([0-9]{3})\\s/', $responseHeaders[0], $matches)) {
            $status = (int) $matches[1];
        }

        if ($stream === false) {
            if ($status === 0) {
                throw new RuntimeException('Unable to reach the configured inference service.');
            }

            return ['status' => $status, 'body' => ''];
        }

        try {
            $responseBody = stream_get_contents($stream, self::MAX_RESPONSE_BYTES);
        } finally {
            fclose($stream);
        }

        if ($responseBody === false) {
            throw new RuntimeException('Unable to read the inference service response.');
        }

        return ['status' => $status, 'body' => $responseBody];
    }
}
