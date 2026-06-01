<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Guards;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

use j45l\functional\Guards\GuardingArray;

use function PHPUnit\Framework\assertSame;

#[CoversClass(GuardingArray::class)]
final class GuardingArrayTest extends TestCase
{
    public function testForReturnsAGuardingArrayInstance(): void
    {
        $instance = GuardingArray::for([1, 2, 3]);

        assertSame([1, 2, 3], $instance->hasAtLeast(1));
    }

    public function testIsSubsetOfReturnsTheArrayWhenAllValuesAppearInTheSuperset(): void
    {
        $subset = [1, 2];

        assertSame($subset, GuardingArray::for($subset)->isSubsetOf([1, 2, 3, 4]));
    }

    public function testIsSubsetOfMatchesAnEmptyArrayAgainstAnythingIncludingEmpty(): void
    {
        assertSame([], GuardingArray::for([])->isSubsetOf([]));
        assertSame([], GuardingArray::for([])->isSubsetOf([1, 2]));
    }

    public function testIsSubsetOfComparesValuesNotKeys(): void
    {
        $subset = ['a' => 1, 'b' => 2];

        assertSame($subset, GuardingArray::for($subset)->isSubsetOf(['x' => 1, 'y' => 2, 'z' => 3]));
    }

    public function testIsSubsetOfThrowsWhenAValueIsMissingFromTheSuperset(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('The given subset is not a subset of the superset.');

        GuardingArray::for([1, 2, 99])->isSubsetOf([1, 2, 3]);
    }

    /**
     * @return array<string, array{array<int>, int}>
     */
    public static function hasAtLeastSuccessProvider(): array
    {
        return [
            'exact count' => [[1, 2, 3], 3],
            'more than required' => [[1, 2, 3], 1],
            'zero required against empty' => [[], 0],
            'zero required against non-empty' => [[1], 0],
        ];
    }

    /**
     * @param array<int> $array
     */
    #[DataProvider('hasAtLeastSuccessProvider')]
    public function testHasAtLeastReturnsTheArrayWhenCountIsSufficient(array $array, int $count): void
    {
        assertSame($array, GuardingArray::for($array)->hasAtLeast($count));
    }

    public function testHasAtLeastThrowsWhenThereAreNotEnoughElements(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('The given array has not enough elements, 5 expected.');

        GuardingArray::for([1, 2])->hasAtLeast(5);
    }

    public function testHasAtLeastThrowsWhenEmptyAndAtLeastOneIsRequired(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('The given array has not enough elements, 1 expected.');

        GuardingArray::for([])->hasAtLeast(1);
    }

    public function testIsEmptyReturnsTheArrayWhenEmpty(): void
    {
        assertSame([], GuardingArray::for([])->isEmpty());
    }

    public function testIsEmptyThrowsWhenTheArrayIsNotEmpty(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('The given array is not empty.');

        GuardingArray::for([1])->isEmpty();
    }
}
