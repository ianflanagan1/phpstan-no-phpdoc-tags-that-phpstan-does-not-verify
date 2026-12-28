<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\DocumentationTags;

/**
 * @deprecated Use Successor.
 * @not-deprecated
 * @internal
 * @api
 * @no-named-arguments
 * @see Successor
 * @link https://example.com/
 * @since 1.0
 * @todo Split it.
 */
final class Documented
{
    /**
     * @deprecated Use Successor.
     * @not-deprecated
     * @internal
     * @api
     * @no-named-arguments
     * @see Successor
     * @link https://example.com/
     * @since 1.0
     * @todo Split it.
     */
    public const int LIMIT = 1;

    /**
     * @deprecated Use Successor.
     * @not-deprecated
     * @internal
     * @api
     * @no-named-arguments
     * @see Successor
     * @link https://example.com/
     * @since 1.0
     * @todo Split it.
     */
    public $untyped;

    /**
     * @deprecated Use Successor.
     * @not-deprecated
     * @internal
     * @api
     * @no-named-arguments
     * @see Successor
     * @link https://example.com/
     * @since 1.0
     * @todo Split it.
     */
    use Helpers;

    public function __construct(
        /**
         * @deprecated Use Successor.
         * @not-deprecated
         * @internal
         * @api
         * @no-named-arguments
         * @see Successor
         * @link https://example.com/
         * @since 1.0
         * @todo Split it.
         */
        public int $promoted,
        /**
         * @deprecated Use Successor.
         * @not-deprecated
         * @internal
         * @api
         * @no-named-arguments
         * @see Successor
         * @link https://example.com/
         * @since 1.0
         * @todo Split it.
         */
        public $untypedPromoted,
    ) {
    }

    /**
     * @deprecated Use Successor.
     * @not-deprecated
     * @internal
     * @api
     * @no-named-arguments
     * @see Successor
     * @link https://example.com/
     * @since 1.0
     * @todo Split it.
     */
    public function run(
        /**
         * @deprecated Use Successor.
         * @not-deprecated
         * @internal
         * @api
         * @no-named-arguments
         * @see Successor
         * @link https://example.com/
         * @since 1.0
         * @todo Split it.
         */
        int $count,
    ): int {
        /**
         * @deprecated Use Successor.
         * @not-deprecated
         * @internal
         * @api
         * @no-named-arguments
         * @see Successor
         * @link https://example.com/
         * @since 1.0
         * @todo Split it.
         */
        return $count;
    }
}

trait Helpers
{
}
