<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\MisplacedAndUnknownTags;

/**
 * @var int
 * @extends Base
 */
function run(int $count): int
{
    /** @param int $count */
    return $count;
}

/**
 * @sealed Base
 * @phpstan-inheritors Base
 * @psalm-internal Here
 * @phpstan-deprecated
 * @author Somebody
 * @covers Base
 * @inheritDoc
 * @type Alias int
 * @import-type Imported from Imports
 * @psalm-extends Base
 * @phpstan-template-extends Base
 * @psalm-implements Box
 * @psalm-template-implements Box
 */
abstract class Base
{
    /** @template T */
    public int $count = 0;

    /** @return int */
    public const int LIMIT = 1;

    /** @use Helpers<int> */
    public function helpers(): void
    {
    }

    /**
     * @psalm-use Helpers<int>
     * @phpstan-template-use Helpers<int>
     */
    use Helpers;

    public function plainParameter(
        /** @var int */
        int $count,
    ): void {
    }
}

trait Helpers
{
}
