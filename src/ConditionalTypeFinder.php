<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify;

use Override;
use PHPStan\PhpDocParser\Ast\Node;
use PHPStan\PhpDocParser\Ast\NodeTraverser;
use PHPStan\PhpDocParser\Ast\NodeVisitor;
use PHPStan\PhpDocParser\Ast\Type\ConditionalTypeForParameterNode;
use PHPStan\PhpDocParser\Ast\Type\ConditionalTypeNode;

/**
 * Finds a conditional type at any depth of a PHPDoc node
 */
final class ConditionalTypeFinder implements NodeVisitor
{
    private bool $found = false;

    private function __construct()
    {
    }

    public static function hasOne(Node $node): bool
    {
        $finder = new self();
        $traverser = new NodeTraverser([$finder]);
        $traverser->traverse([$node]);

        return $finder->found;
    }

    #[Override]
    public function beforeTraverse(array $nodes): ?array
    {
        return null;
    }

    #[Override]
    public function enterNode(Node $node): ?int
    {
        if ($node instanceof ConditionalTypeNode || $node instanceof ConditionalTypeForParameterNode) {
            $this->found = true;

            return NodeTraverser::STOP_TRAVERSAL;
        }

        return null;
    }

    #[Override]
    public function leaveNode(Node $node): null
    {
        return null;
    }

    #[Override]
    public function afterTraverse(array $nodes): ?array
    {
        return null;
    }
}
