<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\AssertedTags;

use InvalidArgumentException;

/**
 * @phpstan-assert int $value
 * @psalm-assert-if-true int $value
 * @assert-if-false int $value
 */
function isInt(mixed $value): bool
{
    return true;
}

/**
 * @template T
 */
final class Collection
{
    /**
     * @phpstan-self-out self<int>
     * @this-out self<int>
     */
    public function retype(): void
    {
    }
}

/**
 * @property int $count
 * @property-read int $read
 * @phpstan-property-write int $written
 * @method int total()
 * @mixin Collection
 */
final class Magic
{
}

/**
 * @param-closure-this Collection $callback
 * @param-immediately-invoked-callable $callback
 * @phpstan-param-later-invoked-callable $callback
 * @invokes $callback
 */
function call(\Closure $callback): void
{
}

/**
 * @final
 * @readonly
 * @psalm-immutable
 */
class Modified
{
    /**
     * @phpstan-allow-private-mutation
     * @phpstan-readonly-allow-private-mutation
     */
    public int $count = 0;
}

/**
 * @phpstan-all-methods-pure
 * @phpstan-all-methods-impure
 */
final class Purity
{
    /**
     * @pure
     * @phpstan-impure
     * @psalm-pure-unless-callable-is-impure
     * @phpstan-pure-unless-parameter-passed $value
     * @phpstan-side-effect-free
     */
    public function compute(int $value): int
    {
        return $value;
    }
}

function throwing(): void
{
    throw new InvalidArgumentException('negative');
}

/**
 * @throws void
 */
function caller(): void
{
    try {
        throwing();
    } catch (InvalidArgumentException) {
    }
}
