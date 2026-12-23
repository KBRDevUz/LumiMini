<?php

declare(strict_types=1);

namespace LumiMini\Cognitive;

interface ChatModel
{
    /**
     * @param list<array{role: string, content: string}> $messages
     */
    public function generate(array $messages): string;
}
