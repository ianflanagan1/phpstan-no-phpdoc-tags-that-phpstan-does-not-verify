<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\FunctionTags;

/**
 * @template T
 * @template-covariant U
 * @template-contravariant V
 * @param T $value
 * @param-out int $count
 * @return T
 */
function plain(mixed $value, mixed &$count): mixed
{
    $count = 1;

    return $value;
}

/**
 * @phpstan-template T
 * @phpstan-template-covariant U
 * @phpstan-template-contravariant V
 * @phpstan-param T $value
 * @phpstan-param-out int $count
 * @phpstan-return T
 */
function phpstanForms(mixed $value, mixed &$count): mixed
{
    $count = 1;

    return $value;
}

/**
 * @psalm-template T
 * @psalm-template-covariant U
 * @psalm-template-contravariant V
 * @psalm-param T $value
 * @psalm-param-out int $count
 * @psalm-return T
 */
function psalmForms(mixed $value, mixed &$count): mixed
{
    $count = 1;

    return $value;
}

final class Methods
{
    /**
     * @template T
     * @template-covariant U
     * @template-contravariant V
     * @param T $value
     * @param-out int $count
     * @return T
     */
    public function plain(mixed $value, mixed &$count): mixed
    {
        $count = 1;

        return $value;
    }

    /**
     * @phpstan-template T
     * @phpstan-template-covariant U
     * @phpstan-template-contravariant V
     * @phpstan-param T $value
     * @phpstan-param-out int $count
     * @phpstan-return T
     */
    public static function phpstanForms(mixed $value, mixed &$count): mixed
    {
        $count = 1;

        return $value;
    }

    /**
     * @psalm-template T
     * @psalm-template-covariant U
     * @psalm-template-contravariant V
     * @psalm-param T $value
     * @psalm-param-out int $count
     * @psalm-return T
     */
    public function psalmForms(mixed $value, mixed &$count): mixed
    {
        $count = 1;

        return $value;
    }
}
