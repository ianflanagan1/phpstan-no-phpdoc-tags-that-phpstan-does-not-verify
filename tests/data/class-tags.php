<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\ClassTags;

/** @template T */
interface Box
{
}

/** @template T */
abstract class Base
{
}

final class Variant
{
}

/**
 * @template T
 * @template-covariant U
 * @template-contravariant V
 * @extends Base<T>
 * @template-extends Base<T>
 * @implements Box<T>
 * @template-implements Box<T>
 * @consistent-constructor
 * @phpstan-sealed Variant
 * @psalm-inheritors Variant
 * @phpstan-require-extends Base
 * @phpstan-require-implements Box
 * @psalm-require-extends Base
 * @psalm-require-implements Box
 */
abstract class PlainClass extends Base implements Box
{
}

/**
 * @phpstan-template T
 * @phpstan-template-covariant U
 * @phpstan-template-contravariant V
 * @phpstan-extends Base<T>
 * @phpstan-implements Box<T>
 * @phpstan-type Alias int
 * @phpstan-import-type Imported from Imports
 * @phpstan-consistent-constructor
 */
abstract class PhpstanClass extends Base implements Box
{
}

/**
 * @psalm-template T
 * @psalm-template-covariant U
 * @psalm-template-contravariant V
 * @psalm-type Alias int
 * @psalm-import-type Imported from Imports
 * @psalm-consistent-constructor
 */
abstract class PsalmClass extends Base implements Box
{
}

/**
 * @template T
 * @template-covariant U
 * @template-contravariant V
 * @extends Box<T>
 * @template-extends Box<T>
 * @phpstan-sealed Variant
 * @psalm-inheritors Variant
 * @phpstan-require-extends Base
 * @phpstan-require-implements Box
 * @psalm-require-extends Base
 * @psalm-require-implements Box
 */
interface PlainInterface extends Box
{
}

/**
 * @phpstan-template T
 * @phpstan-template-covariant U
 * @phpstan-template-contravariant V
 * @phpstan-extends Box<T>
 * @phpstan-type Alias int
 * @phpstan-import-type Imported from Imports
 */
interface PhpstanInterface extends Box
{
}

/**
 * @psalm-template T
 * @psalm-template-covariant U
 * @psalm-template-contravariant V
 * @psalm-type Alias int
 * @psalm-import-type Imported from Imports
 */
interface PsalmInterface extends Box
{
}

/**
 * @template T
 * @template-covariant U
 * @template-contravariant V
 * @phpstan-require-extends Base
 * @phpstan-require-implements Box
 * @psalm-require-extends Base
 * @psalm-require-implements Box
 */
trait PlainTrait
{
}

/**
 * @phpstan-template T
 * @phpstan-template-covariant U
 * @phpstan-template-contravariant V
 * @phpstan-type Alias int
 * @phpstan-import-type Imported from Imports
 */
trait PhpstanTrait
{
}

/**
 * @psalm-template T
 * @psalm-template-covariant U
 * @psalm-template-contravariant V
 * @psalm-type Alias int
 * @psalm-import-type Imported from Imports
 */
trait PsalmTrait
{
}

/**
 * @template T
 * @implements Box<T>
 * @template-implements Box<T>
 */
enum PlainEnum implements Box
{
}

/**
 * @phpstan-template T
 * @phpstan-implements Box<T>
 * @phpstan-type Alias int
 * @phpstan-import-type Imported from Imports
 */
enum PhpstanEnum implements Box
{
}

/**
 * @psalm-template T
 * @psalm-type Alias int
 * @psalm-import-type Imported from Imports
 */
enum PsalmEnum implements Box
{
}

final class UsesTraits
{
    /**
     * @use PlainTrait<int>
     * @template-use PlainTrait<int>
     */
    use PlainTrait;

    /**
     * @phpstan-use PhpstanTrait<int>
     */
    use PhpstanTrait;

    use PsalmTrait;
}
