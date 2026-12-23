<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Memory\PostgresConversationStore;
use PDO;
use PHPUnit\Framework\TestCase;

final class PostgresConversationStoreTest extends TestCase
{
    private ?PDO $database = null;
    private ?PostgresConversationStore $store = null;

    protected function setUp(): void
    {
        $dsn = getenv('LUMI_TEST_POSTGRES_DSN');
        if (!is_string($dsn) || $dsn === '') {
            self::markTestSkipped('LUMI_TEST_POSTGRES_DSN is not configured.');
        }
        if (!in_array('pgsql', PDO::getAvailableDrivers(), true)) {
            self::markTestSkipped('PDO PostgreSQL driver is not installed.');
        }

        $this->database = new PDO(
            $dsn,
            getenv('LUMI_TEST_POSTGRES_USER') ?: null,
            getenv('LUMI_TEST_POSTGRES_PASSWORD') ?: null,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
        );
        $this->store = new PostgresConversationStore($this->database);
        $this->database->exec('TRUNCATE TABLE messages RESTART IDENTITY');
    }

    public function testExchangeIsAtomicOrderedAndScopedToUser(): void
    {
        self::assertNotNull($this->store);

        $this->store->appendExchange('alice', 'conversation-1', 'Hello', 'Hi there');
        $this->store->appendExchange('alice', 'conversation-1', 'What is 2+2?', '4');

        $history = $this->store->recent('alice', 'conversation-1', 8);
        self::assertCount(4, $history);
        self::assertSame(['user', 'assistant', 'user', 'assistant'], array_column($history, 'role'));
        self::assertSame(['Hello', 'Hi there', 'What is 2+2?', '4'], array_column($history, 'content'));
        self::assertSame([], $this->store->recent('bob', 'conversation-1', 8));
    }

    public function testRecentReturnsOnlyNewestMessagesInChronologicalOrder(): void
    {
        self::assertNotNull($this->store);

        $this->store->appendExchange('alice', 'conversation-2', 'first', 'first reply');
        $this->store->appendExchange('alice', 'conversation-2', 'second', 'second reply');

        $history = $this->store->recent('alice', 'conversation-2', 2);
        self::assertSame(['second', 'second reply'], array_column($history, 'content'));
    }
}
