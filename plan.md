# Plan — make collection functions iterable-friendly

The goal is to move from "most functions take `iterable` but return `array`, and a handful only take `array`" to "every collection function accepts any `iterable` as input, and lazy variants are available where laziness has a meaningful payoff".

The work splits into two phases. Phase 1 is BC-safe and removes the surprise of "this one only accepts arrays". Phase 2 introduces lazy (`Generator`-returning) variants for the functions where laziness actually buys something.

---

## 1. Current state — audit

### Functions that only accept `array` (the real wart)

| Function | Signature | Why it's array-only |
|---|---|---|
| `merge` | `merge(array ...$arrays): array` | Calls `array_merge`. |
| `zip` | `zip(array $collections, ?callable $interlaceFn = null): array` | Uses `array_keys`, `$collection[$index]`. |
| `unzip` | `unzip(array $collection, ...)` | Uses positional subscripts on each item. |
| `cartesianProduct` | `cartesianProduct(array $collections, ...): array` | Recursive, calls `head`/`tail` on the outer wrapper. |
| `unindex` | `unindex(array $collection): array` | Pure `array_values` wrapper. |

### Functions whose signature says `iterable` but **break on a non-array iterable**

| Function | Bug |
|---|---|
| `reduceRight` | Uses `end()`, `key()`, `current()`, `prev()` — those only work on arrays (and `ArrayObject`-likes). Will silently misbehave or warn on `Generator`. |
| `tail` (no predicate) | `array_slice((array) $collection, 1, ...)` — `(array) $generator` produces `[$generator]`, not its yielded items. |

### Functions that take `iterable` but materialise to `array`

Either fine as-is (no laziness payoff) or candidates for a lazy sibling:

`map`, `flatMap`, `select`, `reject`, `pluck`, `reindex`, `from`, `upTo`, `take` (the multi-key form), `butLast`, `traverse`, `crossCompareSet`.

### Functions that already work on iterables and stay eager (consumers)

These are scalar reducers. They consume the iterable once and return a value — nothing to make lazy:

`reduce`, `fold`, `foldRight`, `sum`, `concat`, `first`, `last`, `head`, `every`, `some`, `none`, `best`, `worst`, `mapFirst`.

`foldRight` is special: it must walk the iterable to the end before folding, so it materialises internally via `iterator_to_array`. That stays.

### Functions that are already lazy

`toGenerator`, `mergeGenerator`, `yieldIterable`. Good — keep, build on them.

---

## 2. Phase 1 — widen inputs and fix latent bugs (BC-safe)

**Goal:** any function that takes a collection should accept any `iterable`. No caller breaks (an `array` *is* an `iterable`).

### Per-function changes

| Function | Change | Notes |
|---|---|---|
| `merge` | Accept `iterable ...$collections`. Internally `iterator_to_array` each non-array arg, then `array_merge`. | Mostly straightforward. Watch: `array_merge` re-indexes integer keys — preserved behaviour. |
| `zip` | Accept `iterable $collections` (and each inner collection `iterable`). Materialise inner collections once before walking, since the algorithm needs `array_keys` and random access on them. | Two-level materialisation. |
| `unzip` | Accept `iterable $collection`. Each yielded item is still expected to be array-like `[$left, $right]`. | One-level materialisation via the existing `reduce`. |
| `cartesianProduct` | Accept `iterable $collections` (outer) and any inner iterables. Normalise via existing `toArray` helper before consuming. | Algorithm already uses `head`/`tail`/`map`, those just need to keep working — they already accept iterable. Make sure `head($collections)` doesn't consume a one-shot generator we still need; materialise outer first. |
| `unindex` | Accept `iterable $collection`. `array_values(toArray($collection))`. | Trivial. |
| `reduceRight` | Replace the `end/key/prev` pointer dance with `iterator_to_array` + reversed `foreach`. | **Bug fix**, not just widening. Today it silently breaks on generators. |
| `tail` (no-predicate branch) | Replace `(array) $collection` with `toArray($collection)`. | **Bug fix**. |
| `butLast` | Already calls `iterator_to_array` for non-arrays — leave. | No change. |
| `crossCompareSet` | Already materialises with `iterator_to_array` when needed — leave. | No change. |
| `flatMap` | Already iterable-clean; the callback's result can already be iterable. | No change. |

### What stays untouched in Phase 1

- All eager `iterable`-in, `array`-out functions keep their signatures. We're only fixing the holes.
- All scalar reducers stay as-is.
- `Sequences/*`, `Tuples/*`, `Optimization/*` — untouched.

### Tests

For each function touched, add at least one test that passes a `Generator` (use `yieldIterable` or a small inline `function () { yield ...; }`) and asserts the same result as the array version. The existing `MergeGeneratorTest` is a template.

Most likely to surface real bugs: `reduceRight`, `tail`, `cartesianProduct`. Those need a generator test specifically.

### Phpstan/static-typing

Most function docblocks already say `iterable<T>`. The argument changes from `array` → `iterable` should keep level 8 clean. Where a function feeds another that requires an array internally, the inner call should go through `toArray` so PHPStan sees an `array` again.

### Suggested commit shape

One commit per function or per closely-related group:
1. `Widen merge/unindex to iterable` (the trivial ones)
2. `Widen zip/unzip to iterable`
3. `Widen cartesianProduct to iterable`
4. `Fix reduceRight on non-array iterables`
5. `Fix tail on non-array iterables`

Mutation testing should stay at 100% MSI throughout — the change is mostly defensive.

---

## 3. Phase 2 — lazy variants where laziness pays

**Goal:** offer `Generator`-returning siblings for transforms that can be streamed. Don't replace existing eager functions (BC), just sit alongside them.

### Two design options

**(a) Suffix convention.** Add `mapLazy`, `selectLazy`, `flatMapLazy`, `rejectLazy`, `reindexLazy`, `fromLazy`, `upToLazy`. Lives in the existing namespace.

**(b) Sub-namespace.** Add `j45l\functional\Lazy\map`, `Lazy\select`, … Mirror the eager API in a separate namespace.

Trade-off: (a) is one import per use, easier discovery via IDE autocomplete; (b) is cleaner when an author wants to flip a whole module to lazy mode (`use function j45l\functional\Lazy\…`) but doubles the function count visible at the root.

**Recommendation:** (b) sub-namespace. It also leaves the root namespace stable and matches how `Tuples\` and `Sequences\` are organised today.

### Which functions get lazy siblings

Pure local transforms — yes:

| Eager | Lazy sibling | Notes |
|---|---|---|
| `map` | `Lazy\map` | One-yield-per-input, trivial. |
| `flatMap` | `Lazy\flatMap` | Yield from each iterable result. |
| `select` / `reject` | `Lazy\select` / `Lazy\reject` | Filter — straightforward. |
| `pluck` | `Lazy\pluck` | Derived from `Lazy\map`. |
| `reindex` | `Lazy\reindex` | Key remap. |
| `from` | `Lazy\from` | Stream once the predicate first matches. |
| `upTo` | `Lazy\upTo` | Short-circuiting — laziness lets the input generator stop early too. |

Skip (laziness doesn't help):

- `butLast` — needs to know the last item, so it must buffer one element ahead. Can be done as a generator, but the payoff is small. Optional.
- `tail` (predicate form) — derived from `select`; provide `Lazy\tail` if `Lazy\select` is provided.
- `traverse` — recursive, walks a tree shape, accumulates by `reduce`. Hard to stream meaningfully; leave eager.
- `cartesianProduct` / `crossCompareSet` — produce N×M / N(N-1)/2 outputs, but the algorithm needs random access on at least one side. A streaming version is possible but isn't trivial and isn't obviously useful. Defer.
- `zip` / `unzip` — `zip` already walks all collections in parallel; a `Lazy\zip` taking N iterables and yielding tuples until the shortest exhausts is useful and worth doing. `unzip` produces two collections, harder to make lazy without leaking buffer.

### Tests

Mirror each lazy function's tests from its eager counterpart, asserting via `assertYields` (already provided by the PHPUnit helper). Add tests that verify laziness specifically: pass an infinite generator (e.g. `LinearSequence`), apply `Lazy\map`/`Lazy\select` + `take`-like consumption, and assert it terminates.

### A small consumer helper

Add `j45l\functional\Lazy\takeN(iterable $it, int $n): Generator` to let lazy pipelines be bounded in tests and at call sites. This is the natural counterpart to `from`/`upTo` for "take the first N items" semantics. (Not present today.)

### Phpstan/static-typing

Lazy variants should declare `Generator<TKey, TValue>` returns. Generics are already in use; phpstan-level-8 should remain clean.

---

## 4. README & documentation

After Phase 1:

- Update the **Design notes** section of `README.md`. Today it says "Most functions accept any iterable as input and return an array." After Phase 1, it should say "All collection functions accept any `iterable` as input. They return an `array` by default; lazy `Generator`-returning siblings live under the `Lazy\` namespace."

- Regenerate `documentation/Functions.md` entries for any function whose signature changed (the `array` → `iterable` widening). For Phase 2, add a "Lazy" section.

---

## 5. Out of scope

- Reworking `foldRight` / `reduceRight` into truly streaming variants — both inherently need the end of the iterable first. Materialisation is the right behaviour.
- Touching `Sequences/`, `Tuples/`, `Optimization/`, PHPUnit helpers.
- Removing or renaming any existing function.

---

## 6. Rough order of work

1. Phase 1 widenings (small commits, one per function/group).
2. Phase 1 bug fixes (`reduceRight`, `tail`).
3. Add `MergeGenerator`-style generator tests for every widened function.
4. README design-notes edit for Phase 1.
5. Phase 2: create `Lazy\` namespace, port `map`/`select`/`reject`/`flatMap`/`reindex`/`from`/`upTo`/`zip`/`pluck` one at a time, each with `assertYields` tests including at least one infinite-generator test.
6. Add `Lazy\takeN` consumer helper.
7. Documentation & README update for Phase 2.

Each Phase 1 commit should leave the build green (phpunit + phpstan + infection at 100% MSI). Phase 2 additions should not affect any existing test.
