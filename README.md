# Functional-php

Functional primitives for PHP 8.2+, inspired by several functional libraries such as
[lstrojny/functional-php](https://github.com/lstrojny/functional-php), [Typelevel Cats](https://typelevel.org/cats/),
Scala, SML, etc.

This library provides a small, opinionated toolbox to write PHP in a functional style: working with collections as
first-class values, composing behaviour out of small functions, and keeping side effects contained.

## What you get

### Collection filtering and selection
Pick elements out of any `iterable` without hand-rolling loops: `first` / `last` / `head` / `tail`, `butLast`, `take`,
`pick`, `pluck`, `select` / `reject`, `maxBy` / `minBy`, and `collect` for matching against nested tree-like data.

### Collection transformation
Reshape and combine collections: `map`, `flatMap`, `reindex`, `fold` / `foldRight`, `reduce` / `reduceRight`, `sum`,
`merge` / `chain`, `zip` / `unzip`, `concat`, `cartesianProduct`, `crossCompareSet`, `from` / `upTo`,
`recurseTimes`, and conversions between iterables, arrays and generators (`toArray`, `toGenerator`, `toIterable`,
`yieldIterable`, `unindex`).

### Function composition, partial application and currying
Build new functions out of existing ones: `compose`, `pipe`, `partial`, `partialRight`.

### Logic and predicate helpers
Combine and negate predicates and ask boolean questions of collections: `every`, `some`, `none`, `not`.

### Value functions
Tiny building blocks that show up everywhere when composing: `identity`, `noop`, `trueFn`, `falseFn`, `constant`, `let`.

### Object & type functions
Work with values whose type or shape needs checking or adjusting: `isAOr`, `isClosureOr`, `cloneWith` (clones an object
and runs a closure bound to it, so even private properties can be set on the copy).

### Loop and effect functions
Express imperative-shaped work without leaving the functional style: `doWhile`, `doUntil`, `doEach`, `also` (run a side
effect and pass the value through), `delay`, `tryOrThrow`.

### Optimization
`tailRecursion` decorates a recursive closure with a trampoline so deep recursion does not blow the PHP stack, and
`MemoizeTrait` caches results of pure methods.

### Sequences
Lazy numeric sequences as iterable objects: `LinearSequence`, `ExponentialSequence`, `FibonacciSequence`, plus the
underlying `Sequence` / `SequenceIterator` to roll your own.

### Tuples
Simple immutable `Pair` and `Triplet` value objects, with factory helpers — useful as return types for functions that
naturally produce two or three related values (and as the output of `crossCompareSet`).

### PHPUnit helpers
A handful of assertion helpers in `PHPUnitFunctions.php` for testing code written in this style.

## Design notes

* The library targets PHP 8.4+.
* All collection functions accept any `iterable` as input.
* Only `\Closure` is accepted where a function is expected (not the looser `callable`). Wrap anything else in an arrow
  function, e.g. `fn(...$a) => strtolower(...$a)`.

### Laziness: transforms return `Generator`, reducers return values

Collection **transforms** are lazy — they return `Generator`:

| Returns `Generator` (lazy) | `map`, `select`, `reject`, `flatMap`, `pluck`, `reindex`, `from`, `upTo`, `take`, `tail`, `unindex`, `merge`, `chain`, `toGenerator`, `yieldIterable` |
|---|---|

Collection **reducers** are eager — they collapse to a single value or an aggregated collection:

| Returns scalar / array (eager) | `reduce`, `reduceRight`, `fold`, `foldRight`, `sum`, `first`, `last`, `head`, `every`, `some`, `none`, `maxBy`, `minBy`, `mapFirst`, `zip`, `unzip`, `cartesianProduct`, `collect`, `crossCompareSet`, `butLast`, `toArray` |

Why: the transform/reducer distinction is sharp — transforms map elements to new elements (laziness is meaningful, especially for chains and infinite sources); reducers consume the whole input anyway.

### `*Array` eager siblings

Every lazy transform has a sibling with an `Array` suffix that returns an
`array` directly — same algorithm, no `Generator` overhead. Use these when you
know you need an array out (matters in tight loops or when the result is
immediately consumed by an array function):

```php
$out = mapArray([1, 2, 3], fn ($x) => $x * 2);          // [2, 4, 6]
$out = selectArray([1, 2, 3, 4], fn ($x) => $x > 2);     // [2 => 3, 3 => 4]
$out = mergeArray([1, 2], [3, 4]);                        // [1, 2, 3, 4]
```

Pairs:

| Lazy (`Generator`) | Eager (`array`) |
|---|---|
| `map` | `mapArray` |
| `select` | `selectArray` |
| `reject` | `rejectArray` |
| `flatMap` | `flatMapArray` |
| `pluck` | `pluckArray` |
| `reindex` | `reindexArray` |
| `from` | `fromArray` |
| `upTo` | `upToArray` |
| `take` | `takeArray` |
| `tail` | `tailArray` |
| `unindex` | `unindexArray` |
| `merge` | `mergeArray` |

If you already have a lazy result and need an array, wrap it:

```php
$out = iterator_to_array(map([1, 2, 3], fn ($x) => $x * 2));
// or: $out = toArray(map([1, 2, 3], fn ($x) => $x * 2));
```

The two paths produce the same array; `mapArray(...)` is faster (single pass,
no Generator allocation).

To compose lazy transforms (no intermediate arrays allocated):

```php
$squaresOfEvens = map(
    select([1, 2, 3, 4, 5, 6], fn ($x) => $x % 2 === 0),
    fn ($x) => $x ** 2,
);
foreach ($squaresOfEvens as $n) { … }   // yields 4, 16, 36 one at a time
```

### Closure signature

Transform closures receive `(value, key, collection)`:

```php
map($items, fn ($value, $key, $collection) => ...);
```

The `$key` and `$collection` arguments are optional — use them when you need them, omit them otherwise (PHP allows underspecified parameter lists).

## Install

```
composer require j45l/functional-php
```

## Documentation

Per-function reference with signatures and examples: [Functions](./documentation/Functions.md).

For anything not covered there, the unit tests under `tests/` are the source of truth.

## Companion packages

- j45l/monap-php — Monads / Railway Oriented Programming primitives (`Option<T>`, `Result<T, E>`, `Task<T, E>`). Built on top of this library.
