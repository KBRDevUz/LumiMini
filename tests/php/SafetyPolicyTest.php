<?php

declare(strict_types=1);

namespace LumiMini\Tests;

use InvalidArgumentException;
use LumiMini\Safety\SafetyPolicy;
use PHPUnit\Framework\TestCase;

final class SafetyPolicyTest extends TestCase
{
    public function testTrimsValidInput(): void
    {
        self::assertSame('hello', (new SafetyPolicy())->validateInput('  hello  ', 20));
    }

    public function testRejectsEmptyAndOversizedInput(): void
    {
        $policy = new SafetyPolicy();
        try {
            $policy->validateInput('  ', 20);
            self::fail('Expected empty input to be rejected.');
        } catch (InvalidArgumentException) {
            self::assertTrue(true);
        }
        $this->expectException(InvalidArgumentException::class);
        $policy->validateInput('long message', 4);
    }
}
