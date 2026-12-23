<?php

declare(strict_types=1);

namespace LumiMini\\Memory;

interface ConversationRepository
{
    /** @return list<array{role: string, content: string, created_at: string}> */
    public function recent(string $userId, string $conversationId, int $limit): array;

    public function appendExchange(string $userId, string $conversationId, string $message, string $response): void;
}
