<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\DeclarationVarTags;

final class Declarations
{
    /** @var list<int> */
    public array $plain = [];

    /** @phpstan-var list<int> */
    public array $phpstanForm = [];

    /** @psalm-var list<int> */
    public array $psalmForm = [];

    /** @var list<int> */
    public const array PLAIN = [];

    /** @phpstan-var list<int> */
    public const array PHPSTAN_FORM = [];

    /** @psalm-var list<int> */
    public const UNTYPED_CONSTANT = [];

    public function __construct(
        /** @var list<int> */
        public array $plainPromoted,
        /** @phpstan-var list<int> */
        private array $phpstanPromoted,
        /** @psalm-var list<int> */
        public readonly array $psalmPromoted,
    ) {
    }
}
