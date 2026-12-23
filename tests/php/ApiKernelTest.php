<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\API\ApiKernel;
use LumiMini\Cognitive\ChatModel;
use LumiMini\Cognitive\InferenceException;
use LumiMini\Cognitive\Orchestrator;
use LumiMini\Context\ContextBuilder;
use LumiMini\Memory\ConversationStore;
use LumiMini\Router\IntentRouter;
use LumiMini\Runtime\Config;
use LumiMini\Safety\SafetyPolicy;
use PDO;
use PHPUnit\Framework\TestCase;

final class ApiKernelTest extends TestCase
{
    private ApiKernel $kernel;
    private string $tokenA = 'a12345678901234567890123456789012345678';
    private string $tokenB = 'b12345678901234567890123456789012345678';

    protected function setUp(): void
    {
        if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
            self::markTestSkipped('PDO SQLite is not installed in this environment.');
        }
        putenv('LUMI_API_TOKENS=' . json_encode([
            ['token' => $this->tokenA, 'user_id' => 'alice'],
            ['token' => $this->tokenB, 'user_id' => 'bob'],
        ], JSON_THROW_ON_ERROR));
        putenv('LUMI_MAX_MESSAGE_LENGTH=4000');
        putenv('LUMI_CONTEXT_MESSAGE_LIMIT=8');

        $this->kernel = new ApiKernel(
            Config::fromEnvironment(),
            new ConversationStore(new PDO('sqlite::memory:')),
            new Orchestrator(new IntentRouter()),
            new SafetyPolicy(),
            new ContextBuilder(),
        );
    }

    public function testUnauthenticatedRequestsAreRejected(): void
    {
        $result = $this->kernel->handle('POST', '/v1/chat', [], '{"message":"hello"}');
        self::assertSame(401, $result['status']);
    }

    public function testOversizedRequestBodyIsRejected(): void
    {
        $result = $this->kernel->handle(
            'POST',
            '/v1/chat',
            ['Authorization' => 'Bearer ' . $this->tokenA],
            str_repeat('x', 65537),
        );
        self::assertSame(413, $result['status']);
    }

    public function testConfiguredModelResponseIsReturnedAndPersisted(): void
    {
        $model = new ApiKernelTestChatModel('This answer came from the configured model.');
        $this->kernel = new ApiKernel(
            Config::fromEnvironment(),
            new ConversationStore(new PDO('sqlite::memory:')),
            new Orchestrator(new IntentRouter(), $model),
            new SafetyPolicy(),
            new ContextBuilder(),
        );

        $first = $this->request($this->tokenA, 'model-chat', 'Give me a useful answer.');
        $second = $this->request($this->tokenA, 'model-chat', 'Can you expand on that?');

        self::assertSame(200, $first['status']);
        self::assertSame('openai_compatible', $first['body']['mode']);
        self::assertSame('This answer came from the configured model.', $first['body']['response']);
        self::assertSame(200, $second['status']);
        self::assertSame(2, $second['body']['context_messages']);
        self::assertSame('Give me a useful answer.', $model->messages[1]['content']);
        self::assertSame('This answer came from the configured model.', $model->messages[2]['content']);
        self::assertSame('Can you expand on that?', $model->messages[3]['content']);
    }

    public function testInferenceFailureReturns503InsteadOfFakeSuccess(): void
    {
        $this->kernel = new ApiKernel(
            Config::fromEnvironment(),
            new ConversationStore(new PDO('sqlite::memory:')),
            new Orchestrator(new IntentRouter(), new FailingApiKernelChatModel()),
            new SafetyPolicy(),
            new ContextBuilder(),
        );

        $result = $this->request($this->tokenA, 'offline-chat', 'Please answer this.');

        self::assertSame(503, $result['status']);
        self::assertSame('inference_unavailable', $result['body']['error']);
    }

    public function testConversationHistoryIsIsolatedByAuthenticatedUser(): void
    {
        $conversationId = 'shared-id';
        $first = $this->request($this->tokenA, $conversationId, 'Hello');
        $second = $this->request($this->tokenA, $conversationId, 'What can you do?');
        $otherUser = $this->request($this->tokenB, $conversationId, 'Hello');

        self::assertSame(200, $first['status']);
        self::assertSame(2, $second['body']['context_messages']);
        self::assertSame(0, $otherUser['body']['context_messages']);
    }

    /** @return array{status: int, body: array<string, mixed>} */
    private function request(string $token, string $conversationId, string $message): array
    {
        return $this->kernel->handle(
            'POST',
            '/v1/chat',
            ['Authorization' => 'Bearer ' . $token],
            json_encode(['conversation_id' => $conversationId, 'message' => $message], JSON_THROW_ON_ERROR),
        );
    }
}


final class ApiKernelTestChatModel implements ChatModel
{
    public array $messages = [];

    public function __construct(private readonly string $answer)
    {
    }

    public function generate(array $messages): string
    {
        $this->messages = $messages;
        return $this->answer;
    }
}

final class FailingApiKernelChatModel implements ChatModel
{
    public function generate(array $messages): string
    {
        throw new InferenceException('Simulated unavailable model endpoint.');
    }
}
