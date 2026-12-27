<?php

namespace IanFlanagan\PhpstanRules\OnlyCheckedPhpdocTags\Tests\data\UntypedVarTags;

final class Untyped
{
    /** @var list<int> */
    public $ids;

    public function __construct(
        /** @phpstan-var list<int> */
        public $promoted,
    ) {
    }
}
