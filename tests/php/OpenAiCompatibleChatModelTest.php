<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Cognitive\InferenceException;
use LumiMini\Cognitive\OpenAiCompatibleChatModel;
use LumiMini\Runtime\HttpTransport;
use PHPUnit\Framework\TestCase;

final class OpenAiCompatibleChatModelTest extends TestCase
{
    public function testSendsConversationToOpenAiCompatibleEndpointAndReturnsModelText(): void
    {
        $transport = new class implements HttpTransport {
            public array $request = [];

            public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
            {
                $this->request = [
                    'url' => $url,
                    'headers' => $headers,
                    'payload' => json_decode($body, true, 16, JSON_THROW_ON_ERROR),
                    'timeout' => $timeoutSeconds,
                ];
                return [
                    'status' => 200,
                    'body' => json_encode([
                        'choices' => [['message' => ['content' => '  The model generated this answer.  ']]],
                    ], JSON_THROW_ON_ERROR),
                ];
            }
        };

        $model = new OpenAiCompatibleChatModel(
            'https://inference.example.test/v1/',
            'local-lumi-model',
            'test-secret',
            30,
            $transport,
        );
        $answer = $model->generate([
            ['role' => 'system', 'content' => 'Be helpful.'],
            ['role' => 'user', 'content' => 'Explain gravity.'],
        ]);

        self::assertSame('The model generated this answer.', $answer);
        self::assertSame('https://inference.example.test/v1/chat/completions', $transport->request['url']);
        self::assertSame('Bearer test-secret', $transport->request['headers']['Authorization']);
        self::assertSame('local-lumi-model', $transport->request['payload']['model']);
        self::assertSame('Explain gravity.', $transport->request['payload']['messages'][1]['content']);
        self::assertFalse($transport->request['payload']['stream']);
        self::assertSame(30, $transport->request['timeout']);
    }

    public function testRejectsFailedInferenceResponseInsteadOfInventingFallback(): void
    {
        $transport = new class implements HttpTransport {
            public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
            {
                return ['status' => 503, 'body' => '{"error":"offline"}'];
            }
        };

        $model = new OpenAiCompatibleChatModel(
            'http://127.0.0.1:8080/v1',
            'local-model',
            null,
            10,
            $transport,
        );

        $this->expectException(InferenceException::class);
        $model->generate([['role' => 'user', 'content' => 'Hello']]);
    }

    public function testRejectsOversizedResponseBody(): void
    {
        $transport = new class implements HttpTransport {
            public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
            {
                return ['status' => 200, 'body' => str_repeat('x', 65537)];
            }
        };

        $model = new OpenAiCompatibleChatModel('http://localhost:8080/v1', 'local', null, 5, $transport);
        $this->expectException(InferenceException::class);
        $model->generate([['role' => 'user', 'content' => 'Hello']]);
    }

    public function testRejectsInvalidJsonResponse(): void
    {
        $transport = new class implements HttpTransport {
            public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
            {
                return ['status' => 200, 'body' => 'not-json'];
            }
        };

        $model = new OpenAiCompatibleChatModel('http://localhost:8080/v1', 'local', null, 5, $transport);
        $this->expectException(InferenceException::class);
        $model->generate([['role' => 'user', 'content' => 'Hello']]);
    }

    public function testWrapsTransportFailureAsInferenceException(): void
    {
        $transport = new class implements HttpTransport {
            public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
            {
                throw new \\RuntimeException('private transport detail');
            }
        };

        $model = new OpenAiCompatibleChatModel('http://localhost:8080/v1', 'local', null, 5, $transport);
        try {
            $model->generate([['role' => 'user', 'content' => 'Hello']]);
            self::fail('Expected inference failure.');
        } catch (InferenceException $error) {
            self::assertSame('Inference service request failed.', $error->getMessage());
            self::assertStringNotContainsString('private transport detail', $error->getMessage());
        }
    }

    public function testDoesNotSendAuthorizationHeaderWithoutApiKey(): void
    {
        $transport = new class implements HttpTransport {
            public array $headers = [];

            public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
            {
                $this->headers = $headers;
                return ['status' => 200, 'body' => '{"choices":[{"message":{"content":"ok"}}]}'];
            }
        };

        $model = new OpenAiCompatibleChatModel('http://localhost:8080/v1', 'local', null, 5, $transport);
        self::assertSame('ok', $model->generate([['role' => 'user', 'content' => 'Hello']]));
        self::assertArrayNotHasKey('Authorization', $transport->headers);
    }

    public function testRejectsEmptyModelContent(): void
    {
        $transport = new class implements HttpTransport {
            public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
            {
                return [
                    'status' => 200,
                    'body' => '{"choices":[{"message":{"content":" "}}]}',
                ];
            }
        };

        $model = new OpenAiCompatibleChatModel('http://localhost:8080/v1', 'local', null, 5, $transport);
        $this->expectException(InferenceException::class);
        $model->generate([['role' => 'user', 'content' => 'Hello']]);
    }
}
