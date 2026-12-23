<?php

declare(strict_types=1);

namespace LumiMini\Safety;

use InvalidArgumentException;

final class SafetyPolicy
{
    public function validateInput(mixed $message, int $maxLength): string
    {
        if (!is_string($message)) {
            throw new InvalidArgumentException('message must be a string.');
        }
        $message = trim($message);
        if ($message === '' || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $message)) {
            throw new InvalidArgumentException('message must contain readable text.');
        }
        if (strlen($message) > $maxLength) {
            throw new InvalidArgumentException('message exceeds the configured length limit.');
        }
        return $message;
    }

    public function validateOutput(string $response): string
    {
        if ($response === '' || strlen($response) > 12000) {
            throw new InvalidArgumentException('The response did not satisfy output constraints.');
        }
        return $response;
    }
}
