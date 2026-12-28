<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify;

/**
 * A doc comment's text, the line it starts on, and where it stands
 */
final readonly class PlacedComment
{
    private function __construct(
        public string $text,
        public int $line,
        public Place $place,
    ) {
    }

    public static function of(string $text, int $line, Place $place): self
    {
        return new self($text, $line, $place);
    }
}
