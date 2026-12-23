<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Cognitive\HttpTransport;
use LumiMini\Cognitive\OpenAICompatibleChatModel;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class OpenAICompatibleChatModelTest extends TestCase
{
    public function testSendsModelAndConversationAndExtractsAssistantText(): void
    {
        $transport = new FakeHttpTransport(200, '{"choices":[{"message":{"content":"A generated answer."}}]}');
        $model = new OpenAICompatibleChatModel('http://localhost:8080/v1/chat/completions', 'test-model', 'secret', 10, 128, $transport);

        $answer = $model->generate([
            ['role' => 'system', 'content' => 'Be helpful.'],
            ['role' => 'user', 'content' => 'Explain gravity.'],
        ]);

        self::assertSame('A generated answer.', $answer);
        $payload = json_decode($transport->body, true, 16, JSON_THROW_ON_ERROR);
        self::assertSame('test-model', $payload['model']);
        self::assertSame('Explain gravity.', $payload['messages'][1]['content']);
        self::assertSame('Bearer secret', $transport->headers['Authorization']);
    }

    public function testRejectsUpstreamHttpErrors(): void
    {
        $model = new OpenAICompatibleChatModel(
            'http://localhost:8080/v1/chat/completions',
            'test-model',
            null,
            10,
            128,
            new FakeHttpTransport(503, '{"error":"offline"}'),
        );
        $this->expectException(RuntimeException::class);
        $model->generate([['role' => 'user', 'content' => 'hello']]);
    }

    public function testRejectsEmptyModelResponse(): void
    {
        $model = new OpenAICompatibleChatModel(
            'http://localhost:8080/v1/chat/completions',
            'test-model',
            null,
            10,
            128,
            new FakeHttpTransport(200, '{"choices":[{"message":{"content":" "}}]}'),
        );
        $this->expectException(RuntimeException::class);
        $model->generate([['role' => 'user', 'content' => 'hello']]);
    }
}

final class FakeHttpTransport implements HttpTransport
{
    public string $body = '';
    public array $headers = [];

    public function __construct(private readonly int $status, private readonly string $response)
    {
    }

    public function post(string $url, array $headers, string $body, int $timeoutSeconds): array
    {
        $this->headers = $headers;
        $this->body = $body;
        return ['status' => $this->status, 'body' => $this->response];
    }
}
