<?php

declare(strict_types=1);

namespace LumiMini\Memory;

use PDO;
use RuntimeException;

final class PostgresConversationStore implements ConversationRepository
{
    public function __construct(private readonly PDO $database)
    {
        $this->database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->database->exec(
            "CREATE TABLE IF NOT EXISTS messages (
                id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
                user_id VARCHAR(64) NOT NULL,
                conversation_id VARCHAR(64) NOT NULL,
                role VARCHAR(16) NOT NULL CHECK (role IN ('user', 'assistant')),
                content TEXT NOT NULL,
                created_at TIMESTAMPTZ NOT NULL
            )"
        );
        $this->database->exec(
            'CREATE INDEX IF NOT EXISTS idx_messages_user_conversation_id
             ON messages (user_id, conversation_id, id)'
        );
    }

    /** @return list<array{role: string, content: string, created_at: string}> */
    public function recent(string $userId, string $conversationId, int $limit): array
    {
        $query = $this->database->prepare(
            'SELECT role, content, created_at FROM (
                SELECT id, role, content, created_at
                FROM messages
                WHERE user_id = :user_id AND conversation_id = :conversation_id
                ORDER BY id DESC
                LIMIT :limit
            ) recent_messages ORDER BY id ASC'
        );
        $query->bindValue(':user_id', $userId, PDO::PARAM_STR);
        $query->bindValue(':conversation_id', $conversationId, PDO::PARAM_STR);
        $query->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $query->execute();

        return array_map(
            static fn (array $row): array => [
                'role' => $row['role'],
                'content' => $row['content'],
                'created_at' => (new \\DateTimeImmutable($row['created_at']))->setTimezone(new \\DateTimeZone('UTC'))->format('Y-m-d\\TH:i:s\\Z'),
            ],
            $query->fetchAll(PDO::FETCH_ASSOC),
        );
    }

    public function appendExchange(string $userId, string $conversationId, string $message, string $response): void
    {
        try {
            $this->database->beginTransaction();
            $statement = $this->database->prepare(
                'INSERT INTO messages (user_id, conversation_id, role, content, created_at)
                 VALUES (:user_id, :conversation_id, :role, :content, :created_at)'
            );
            $createdAt = gmdate('Y-m-d H:i:sP');
            foreach ([['user', $message], ['assistant', $response]] as [$role, $content]) {
                $statement->execute([
                    ':user_id' => $userId,
                    ':conversation_id' => $conversationId,
                    ':role' => $role,
                    ':content' => $content,
                    ':created_at' => $createdAt,
                ]);
            }
            $this->database->commit();
        } catch (\\Throwable $error) {
            if ($this->database->inTransaction()) {
                $this->database->rollBack();
            }
            throw new RuntimeException('Unable to persist conversation exchange.', 0, $error);
        }
    }
}
