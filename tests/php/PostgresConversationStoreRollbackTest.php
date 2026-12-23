<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use LumiMini\Memory\PostgresConversationStore;
use PDO;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class PostgresConversationStoreRollbackTest extends TestCase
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

    public function testAssistantInsertFailureRollsBackTheUserMessage(): void
    {
        self::assertNotNull($this->database);
        self::assertNotNull($this->store);

        $suffix = bin2hex(random_bytes(6));
        $function = 'lumi_test_reject_assistant_' . $suffix;
        $trigger = 'lumi_test_reject_assistant_' . $suffix;

        $functionSql = str_replace(
            '__FUNCTION__',
            $function,
            <<<'SQL'
CREATE FUNCTION public.__FUNCTION__() RETURNS trigger
LANGUAGE plpgsql
AS $$
BEGIN
    IF NEW.role = 'assistant' THEN
        RAISE EXCEPTION 'intentional rollback regression test';
    END IF;
    RETURN NEW;
END;
$$
SQL,
        );

        $this->database->exec($functionSql);
        $this->database->exec(
            'CREATE TRIGGER ' . $trigger
            . ' BEFORE INSERT ON public.messages FOR EACH ROW EXECUTE FUNCTION public.' . $function . '()'
        );

        try {
            try {
                $this->store->appendExchange(
                    'rollback-user',
                    'rollback-conversation',
                    'This user message must not remain',
                    'The trigger rejects this assistant message',
                );
                self::fail('The assistant insert trigger should have aborted the exchange.');
            } catch (RuntimeException $error) {
                self::assertSame('Unable to persist conversation exchange.', $error->getMessage());
            }
        } finally {
            $this->database->exec('DROP TRIGGER IF EXISTS ' . $trigger . ' ON public.messages');
            $this->database->exec('DROP FUNCTION IF EXISTS public.' . $function . '()');
        }

        self::assertSame(
            [],
            $this->store->recent('rollback-user', 'rollback-conversation', 8),
            'The user row must be rolled back when the assistant row cannot be inserted.',
        );
    }
}
