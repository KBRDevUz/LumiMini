<?php

declare(strict_types=1);

namespace LumiMini\Memory;

use PDO;
use RuntimeException;

final class ConversationStore implements ConversationRepository
{
    public function __construct(private readonly PDO $database)
    {
        $this->database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->database->exec('PRAGMA busy_timeout = 3000');
        $this->database->exec(
            'CREATE TABLE IF NOT EXISTS messages (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id TEXT NOT NULL,
                conversation_id TEXT NOT NULL,
                role TEXT NOT NULL CHECK (role IN (\'user\', \'assistant\')),
                content TEXT NOT NULL,
                created_at TEXT NOT NULL
            )'
        );
        $this->database->exec('CREATE INDEX IF NOT EXISTS idx_messages_user_conversation_id ON messages (user_id, conversation_id, id)');
    }

    /** @return list<array{role: string, content: string, created_at: string}> */
    public function recent(string $userId, string $conversationId, int $limit): array
    {
        $query = $this->database->prepare(
            'SELECT role, content, created_at FROM messages
             WHERE user_id = :user_id AND conversation_id = :conversation_id
             ORDER BY id DESC LIMIT :limit'
        );
        $query->bindValue(':user_id', $userId, PDO::PARAM_STR);
        $query->bindValue(':conversation_id', $conversationId, PDO::PARAM_STR);
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->execute();
        return array_reverse($query->fetchAll(PDO::FETCH_ASSOC));
    }

    public function appendExchange(string $userId, string $conversationId, string $message, string $response): void
    {
        $this->database->beginTransaction();
        try {
            $statement = $this->database->prepare(
                'INSERT INTO messages (user_id, conversation_id, role, content, created_at)
                 VALUES (:user_id, :conversation_id, :role, :content, :created_at)'
            );
            $createdAt = gmdate('Y-m-d\TH:i:s\Z');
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
        } catch (\Throwable $error) {
            if ($this->database->inTransaction()) {
                $this->database->rollBack();
            }
            throw new RuntimeException('Unable to persist conversation exchange.', 0, $error);
        }
    }
}
