<?php

declare(strict_types=1);

namespace LumiMini\Runtime;

use RuntimeException;

final class StreamHttpTransport implements HttpTransport
{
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
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $stream = @fopen($url, 'rb', false, $context);
        $responseHeaders = $http_response_header ?? [];
        $status = 0;
        if (isset($responseHeaders[0]) && preg_match('/\s([0-9]{3})\s/', $responseHeaders[0], $matches)) {
            $status = (int) $matches[1];
        }

        if ($stream === false && $status === 0) {
            throw new RuntimeException('Unable to reach the configured inference service.');
        }

        $responseBody = '';
        if (is_resource($stream)) {
            $read = stream_get_contents($stream, 65537);
            fclose($stream);
            if ($read === false) {
                throw new RuntimeException('Unable to read the inference service response.');
            }
            $responseBody = $read;
        }

        return ['status' => $status, 'body' => $responseBody];
    }
}
