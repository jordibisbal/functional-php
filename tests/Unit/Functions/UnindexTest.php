<?php

namespace j45l\functional\Test\Unit\Functions;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

use function iterator_to_array;
use function j45l\functional\unindex;

#[CoversFunction('j45l\functional\unindex')]
class UnindexTest extends TestCase
{
    public function testUnindexedArray(): void
    {
        $this->assertEquals([1, 2, 3], iterator_to_array(unindex([1, 2, 3])));
    }

    public function testIndexedArray(): void
    {
        $this->assertEquals([1, 2, 3], iterator_to_array(unindex(['a' => 1, 'b' => 2, 'c' => 3])));
        $this->assertEquals([1, 2, 3], iterator_to_array(unindex([1 => 1, 2 => 2, 3 => 3])));
    }
}
