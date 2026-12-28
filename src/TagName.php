<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify;

/**
 * A tag's name, split into the tool its spelling names and the tag it spells
 */
final readonly class TagName
{
    private function __construct(
        public Prefix $prefix,
        public string $base,
    ) {
    }

    public static function of(Prefix $prefix, string $base): self
    {
        return new self($prefix, $base);
    }

    /**
     * Parses a name as phpdoc-parser gives it, with its leading `@`
     */
    public static function parse(string $written): self
    {
        $name = substr($written, 1);

        foreach ([Prefix::Phpstan, Prefix::Psalm, Prefix::Phan] as $prefix) {
            if (str_starts_with($name, $prefix->spelling())) {
                return new self($prefix, substr($name, strlen($prefix->spelling())));
            }
        }

        return new self(Prefix::Plain, $name);
    }

    public function written(): string
    {
        return '@' . $this->prefix->spelling() . $this->base;
    }
}
