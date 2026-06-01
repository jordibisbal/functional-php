<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Functions;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function j45l\functional\identity;
use function PHPUnit\Framework\assertSame;

#[CoversFunction('j45l\functional\identity')]
class IdentityTest extends TestCase
{
    /**
     * @return array<mixed>
     */
    public static function valuesProvider(): array
    {
        return [
            'int' => [1],
            'null' => [null],
            'float' => [1.0],
            'string' => ['1'],
            'array' => [[1, 2]],
            'object' => [(object) [1]],
        ];
    }

    #[DataProvider('valuesProvider')]
    public function testFalse(mixed $x): void
    {
        assertSame($x, identity($x));
    }
}
