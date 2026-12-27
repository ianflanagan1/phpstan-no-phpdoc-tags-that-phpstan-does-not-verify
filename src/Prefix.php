<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\OnlyCheckedPhpdocTags;

/**
 * The tool a tag's spelling names, if any
 */
enum Prefix
{
    case Plain;
    case Phpstan;
    case Psalm;
    case Phan;

    public function spelling(): string
    {
        return match ($this) {
            self::Plain => '',
            self::Phpstan => 'phpstan-',
            self::Psalm => 'psalm-',
            self::Phan => 'phan-',
        };
    }
}
