<?php

declare(strict_types = 1);

namespace j45l\functional\Test\Unit\Functions;

use ArrayIterator;
use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

use function j45l\functional\trueFn;
use function j45l\functional\upTo;

#[CoversFunction('j45l\functional\upTo')]
class UpToTest extends TestCase
{
    /** @var Array<mixed> */
    private array $list;
    /** @var ArrayIterator<int, mixed>  */
    private ArrayIterator $listIterator;
    /** @var string[] */
    private array $hash;
    /** @var ArrayIterator<string, mixed>  */
    private ArrayIterator $hashIterator;

    public function setUp(): void
    {
        parent::setUp();

        $this->list = ['value', 'wrong', 'value'];
        $this->listIterator = new ArrayIterator($this->list);
        $this->hash = ['k1' => 'value', 'k2' => 'wrong', 'k3' => 'value'];
        $this->hashIterator = new ArrayIterator($this->hash);
    }

    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function testList(): void
    {
        $callback = static fn ($value, $key, $collection) => $value === 'wrong';

        self::assertSame(['value', 'wrong'], iterator_to_array(upTo($this->list, $callback)));
        self::assertSame(['value', 'wrong'], iterator_to_array(upTo($this->listIterator, $callback)));
    }

    public function testEmptyCollection(): void
    {
        self::assertSame([], iterator_to_array(upTo([], trueFn(...))));
        self::assertSame([], iterator_to_array(upTo(new ArrayIterator([]), trueFn(...))));
    }

    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function testHash(): void
    {
        $callback = static fn ($value, $key, $collection) => $key === 'k2';

        self::assertSame(['k1'=> 'value', 'k2'=> 'wrong'], iterator_to_array(upTo($this->hash, $callback)));
        self::assertSame(['k1'=> 'value', 'k2'=> 'wrong'], iterator_to_array(upTo($this->hashIterator, $callback)));
    }

    public function testPassNoCallableSelectsUpToFirstTruthy(): void
    {
        self::assertSame(['value'], iterator_to_array(upTo($this->list)));
        self::assertSame(['value'], iterator_to_array(upTo($this->listIterator)));
        self::assertSame(['k1' => 'value'], iterator_to_array(upTo($this->hash)));
        self::assertSame(['k1' => 'value'], iterator_to_array(upTo($this->hashIterator)));
        self::assertSame([true], iterator_to_array(upTo([true, false, true])));
        self::assertSame([false, true], iterator_to_array(upTo([false, true, true])));
    }
}
