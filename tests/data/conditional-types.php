<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\ConditionalTypes;

/** @return ($x is int ? non-empty-list<string> : list<string>) */
function rows(int|string $x): array { return []; }

/**
 * @template T of int|string
 * @param T $key
 * @param-out (T is int ? int : string) $out
 * @param (T is int ? int : string) $out
 */
function fill(int|string $key, mixed &$out): void
{
    $out = $key;
}

final class Holder
{
    /** @var array<int, ($x is int ? int : string)> */
    public array $values = [];
}

/**
 * @phpstan-type Row list<(T is int ? int : string)>
 */
final class Aliased
{
}
