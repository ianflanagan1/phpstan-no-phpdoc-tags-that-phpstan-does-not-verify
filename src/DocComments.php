<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify;

use PhpParser\Comment\Doc;
use PhpParser\Node;
use PhpParser\NodeFinder;

/**
 * Finds each doc comment in a file once, with where it stands
 */
final readonly class DocComments
{
    private function __construct()
    {
    }

    /**
     * Each comment is taken once, by its start position, and stands where the first (outermost)
     * node that carries it does.
     *
     * @param array<Node> $nodes
     * @return list<PlacedComment>
     */
    public static function in(array $nodes): array
    {
        $placed = [];
        $finder = new NodeFinder();

        foreach ($finder->find($nodes, static fn (Node $node): bool => true) as $node) {
            foreach ($node->getComments() as $comment) {
                if ($comment instanceof Doc && ! array_key_exists($comment->getStartFilePos(), $placed)) {
                    $placed[$comment->getStartFilePos()] = PlacedComment::of($comment->getText(), $comment->getStartLine(), Place::of($node));
                }
            }
        }

        return array_values($placed);
    }
}
