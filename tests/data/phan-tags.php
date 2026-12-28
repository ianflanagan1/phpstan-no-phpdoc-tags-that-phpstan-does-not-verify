<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\PhanTags;

final class Typed
{
    /** @phan-var list<int> */
    public array $ids = [];

    /**
     * @phan-param int $count
     * @phan-assert int $value
     */
    public function run(int $count, mixed $value): void
    {
        /** @phan-var int $count */
        $count = 1;
    }
}

/** @phan-sealed Typed */
interface Sealed
{
}
