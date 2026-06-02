<?php

namespace j45l\functional\Test\Unit\Functions;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

use function j45l\functional\noop;
use function PHPUnit\Framework\assertNull;

#[CoversFunction('j45l\functional\noop')]
class NoopTest extends TestCase
{
    public function testReturnsNull(): void
    {
        assertNull(noop());
        assertNull(noop(...)());
    }
}
