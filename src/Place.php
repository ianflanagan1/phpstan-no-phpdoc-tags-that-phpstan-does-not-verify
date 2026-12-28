<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify;

use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt;

/**
 * Where a doc comment stands, which decides the tags PHPStan checks in it
 */
enum Place
{
    case FunctionLike;
    case Closure;
    case TypedProperty;
    case UntypedProperty;
    case TypedPromotedParameter;
    case UntypedPromotedParameter;
    case ClassConstant;
    case ClassLike;
    case TraitUse;
    case Statement;
    case Other;

    /**
     * The tags allowed everywhere, in their plain spelling only
     */
    private const array DOCUMENTATION_TAGS = ['deprecated', 'not-deprecated', 'internal', 'api', 'no-named-arguments', 'see', 'link', 'since', 'todo'];

    public static function of(Node $node): self
    {
        return match (true) {
            self::isClosure($node) => self::Closure,
            $node instanceof FunctionLike => self::FunctionLike,
            $node instanceof Stmt\Property => $node->type === null ? self::UntypedProperty : self::TypedProperty,
            $node instanceof Param && $node->isPromoted() => $node->type === null ? self::UntypedPromotedParameter : self::TypedPromotedParameter,
            $node instanceof Stmt\ClassConst => self::ClassConstant,
            $node instanceof Stmt\ClassLike => self::ClassLike,
            $node instanceof Stmt\TraitUse => self::TraitUse,
            $node instanceof Stmt, $node instanceof Expr, $node instanceof Node\Arg, $node instanceof Node\ArrayItem => self::Statement,
            default => self::Other,
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::FunctionLike => 'on a function or method',
            self::Closure => 'on a closure or arrow function',
            self::TypedProperty => 'on a property with a native type',
            self::UntypedProperty => 'on a property with no native type',
            self::TypedPromotedParameter => 'on a promoted constructor parameter with a native type',
            self::UntypedPromotedParameter => 'on a promoted constructor parameter with no native type',
            self::ClassConstant => 'on a class constant',
            self::ClassLike => 'on a class, interface, trait or enum',
            self::TraitUse => 'on a trait use',
            self::Statement => 'on a statement or expression',
            self::Other => 'on this part of the code',
        };
    }

    public function allows(TagName $name): bool
    {
        return in_array($name->written(), $this->exactSpellings(), true)
            || ($name->prefix !== Prefix::Phan && in_array($name->base, $this->prefixableTags(), true))
            || ($name->prefix === Prefix::Plain && in_array($name->base, self::DOCUMENTATION_TAGS, true));
    }

    public static function allowsAnywhere(TagName $name): bool
    {
        foreach (self::cases() as $place) {
            if ($place->allows($name)) {
                return true;
            }
        }

        return false;
    }

    /**
     * The fix for a tag that isn't allowed here: the tags that are
     */
    public function allowedTagsTip(): string
    {
        $parts = [];

        if ($this->prefixableTags() !== []) {
            $parts[] = self::listed(array_map(static fn (string $base): string => '@' . $base, $this->prefixableTags())) . ', each also with a `@phpstan-` or `@psalm-` prefix';
        }

        if ($this->exactSpellings() !== []) {
            $parts[] = self::listed($this->exactSpellings());
        }

        $documentation = self::listed(array_map(static fn (string $base): string => '@' . $base, self::DOCUMENTATION_TAGS));
        $allowed = $parts === [] ? 'only ' . $documentation : implode('; ', $parts) . '; and ' . $documentation;

        return "Take the tag off, or say it in the comment's prose. Allowed {$this->description()}: $allowed.";
    }

    /**
     * The tags allowed here in each of their plain, `@phpstan-` and `@psalm-` spellings
     *
     * @return list<string>
     */
    private function prefixableTags(): array
    {
        return match ($this) {
            self::FunctionLike => ['param', 'return', 'param-out', 'template', 'template-covariant', 'template-contravariant'],
            self::TypedProperty, self::TypedPromotedParameter, self::ClassConstant => ['var'],
            self::ClassLike => ['template', 'template-covariant', 'template-contravariant', 'consistent-constructor'],
            self::Closure, self::TraitUse, self::UntypedProperty, self::UntypedPromotedParameter, self::Statement, self::Other => [],
        };
    }

    /**
     * The tags allowed here in only the spelling written: PHPStan reads no other spelling of them
     *
     * @return list<string>
     */
    private function exactSpellings(): array
    {
        return match ($this) {
            self::ClassLike => [
                '@extends', '@template-extends', '@phpstan-extends', '@implements', '@template-implements', '@phpstan-implements',
                '@phpstan-type', '@psalm-type', '@phpstan-import-type', '@psalm-import-type', '@phpstan-sealed', '@psalm-inheritors',
                '@phpstan-require-extends', '@phpstan-require-implements', '@psalm-require-extends', '@psalm-require-implements',
            ],
            self::TraitUse => ['@use', '@template-use', '@phpstan-use'],
            self::FunctionLike, self::Closure, self::TypedProperty, self::UntypedProperty, self::TypedPromotedParameter,
            self::UntypedPromotedParameter, self::ClassConstant, self::Statement, self::Other => [],
        };
    }

    /**
     * PHPStan reads no closure's PHPDoc. php-parser gives a comment to the outermost node that
     * starts after it, so a comment before a closure that is an argument or a statement is the
     * argument's or the statement's.
     */
    private static function isClosure(Node $node): bool
    {
        $held = match (true) {
            $node instanceof Node\Arg => $node->value,
            $node instanceof Stmt\Expression => $node->expr,
            default => $node,
        };

        return ($held instanceof Expr\Closure || $held instanceof Expr\ArrowFunction)
            && $held->getStartFilePos() === $node->getStartFilePos();
    }

    /**
     * @param list<string> $tags
     */
    private static function listed(array $tags): string
    {
        $quoted = array_map(static fn (string $tag): string => "`$tag`", $tags);
        $last = array_pop($quoted);

        return $quoted === [] ? (string) $last : implode(', ', $quoted) . ' and ' . $last;
    }
}
