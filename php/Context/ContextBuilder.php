<?php

declare(strict_types=1);

namespace LumiMini\Context;

final class ContextBuilder
{
    /** @param list<array{role: string, content: string, created_at: string}> $messages
     *  @return list<array{role: string, content: string}>
     */
    public function build(array $messages): array
    {
        return array_map(
            static fn (array $message): array => [
                'role' => $message['role'],
                'content' => $message['content'],
            ],
            $messages,
        );
    }
}
