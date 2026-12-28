<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\ClosureTags;

$closure = /**
 * @template T
 * @template-covariant U
 * @template-contravariant V
 * @param T $value
 * @param-out int $count
 * @return T
 */ function (mixed $value, mixed &$count): mixed {
    $count = 1;

    return $value;
};

$phpstanClosure = /**
 * @phpstan-template T
 * @phpstan-template-covariant U
 * @phpstan-template-contravariant V
 * @phpstan-param T $value
 * @phpstan-param-out int $count
 * @phpstan-return T
 */ static function (mixed $value, mixed &$count): mixed {
    $count = 1;

    return $value;
};

$psalmClosure = /**
 * @psalm-template T
 * @psalm-template-covariant U
 * @psalm-template-contravariant V
 * @psalm-param T $value
 * @psalm-param-out int $count
 * @psalm-return T
 */ function (mixed $value, mixed &$count): mixed {
    $count = 1;

    return $value;
};

$arrow = /**
 * @template T
 * @template-covariant U
 * @template-contravariant V
 * @param T $value
 * @param-out int $count
 * @return T
 */ fn (mixed $value, mixed &$count): mixed => $value;

$phpstanArrow = /**
 * @phpstan-template T
 * @phpstan-template-covariant U
 * @phpstan-template-contravariant V
 * @phpstan-param T $value
 * @phpstan-param-out int $count
 * @phpstan-return T
 */ fn (mixed $value, mixed &$count): mixed => $value;

$psalmArrow = /**
 * @psalm-template T
 * @psalm-template-covariant U
 * @psalm-template-contravariant V
 * @psalm-param T $value
 * @psalm-param-out int $count
 * @psalm-return T
 */ fn (mixed $value, mixed &$count): mixed => $value;

array_map(/**
 * @param int $value
 * @return int
 */ static fn (int $value): int => $value, [1]);

/** @return int */
static fn (): int => 1;

/**
 * @deprecated Use another.
 * @see array_map()
 */
static fn (): int => 1;
