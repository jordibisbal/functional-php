<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Functions;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

use function j45l\functional\constant;

#[CoversFunction('j45l\functional\constant')]
class ConstantTest extends TestCase
{
    public function testValueWrapsValue(): void
    {
        self::assertEquals(42, constant(42)());
    }
}
