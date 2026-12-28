<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify;

use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocTagNode;

/**
 * Why a tag is reported: each kind is a reason PHPStan doesn't check the tag, with its fix
 */
enum Violation
{
    case StatementVar;
    case Assert;
    case SelfOut;
    case MagicMember;
    case CallableUse;
    case Modifier;
    case Purity;
    case Throws;
    case ConditionalType;
    case Phan;
    case UntypedVar;
    case Unknown;
    case NotAllowedHere;

    private const array ASSERT_TAGS = ['assert', 'assert-if-true', 'assert-if-false'];

    private const array SELF_OUT_TAGS = ['self-out', 'this-out'];

    private const array MAGIC_MEMBER_TAGS = ['property', 'property-read', 'property-write', 'method', 'mixin'];

    private const array CALLABLE_USE_TAGS = ['param-closure-this', 'param-immediately-invoked-callable', 'param-later-invoked-callable', 'invokes'];

    private const array MODIFIER_TAGS = ['final', 'readonly', 'immutable', 'allow-private-mutation', 'readonly-allow-private-mutation'];

    private const array PURITY_TAGS = ['pure', 'impure', 'all-methods-pure', 'all-methods-impure', 'pure-unless-callable-is-impure', 'pure-unless-parameter-passed', 'side-effect-free'];

    /**
     * The reason the tag is reported where it stands, or null where PHPStan checks it
     */
    public static function of(PhpDocTagNode $tag, Place $place): ?self
    {
        $name = TagName::parse($tag->name);

        if ($place->allows($name)) {
            return ConditionalTypeFinder::hasOne($tag) ? self::ConditionalType : null;
        }

        if ($name->prefix === Prefix::Phan && self::phpstanSpellings($name->base, $place) !== []) {
            return self::Phan;
        }

        return match (true) {
            $name->base === 'var' && ($place === Place::UntypedProperty || $place === Place::UntypedPromotedParameter) => self::UntypedVar,
            $name->base === 'var' && $place === Place::Statement => self::StatementVar,
            in_array($name->base, self::ASSERT_TAGS, true) => self::Assert,
            in_array($name->base, self::SELF_OUT_TAGS, true) => self::SelfOut,
            in_array($name->base, self::MAGIC_MEMBER_TAGS, true) => self::MagicMember,
            in_array($name->base, self::CALLABLE_USE_TAGS, true) => self::CallableUse,
            in_array($name->base, self::MODIFIER_TAGS, true) => self::Modifier,
            in_array($name->base, self::PURITY_TAGS, true) => self::Purity,
            $name->base === 'throws' => self::Throws,
            Place::allowsAnywhere($name) => self::NotAllowedHere,
            default => self::Unknown,
        };
    }

    public function identifier(): string
    {
        return 'noPhpdocTagsThatPhpstanDoesNotVerify.' . match ($this) {
            self::StatementVar => 'varOnStatement',
            self::Assert => 'assertTag',
            self::SelfOut => 'selfOutTag',
            self::MagicMember => 'magicMemberTag',
            self::CallableUse => 'callableUseTag',
            self::Modifier => 'modifierTag',
            self::Purity => 'purityTag',
            self::Throws => 'throwsTag',
            self::ConditionalType => 'conditionalType',
            self::Phan => 'phanTag',
            self::UntypedVar => 'varOnUntyped',
            self::Unknown => 'unknownTag',
            self::NotAllowedHere => 'tagNotAllowedHere',
        };
    }

    public function message(string $tag, Place $place): string
    {
        return match ($this) {
            self::StatementVar => "`$tag` on a statement or expression claims a type that PHPStan takes as true without checking it.",
            self::Assert => "`$tag` tells PHPStan a type that it takes as true without checking the function's body against it.",
            self::SelfOut => "`$tag` changes the receiver's type, which PHPStan takes as true without checking the method's body against it.",
            self::MagicMember => "`$tag` declares a member that PHPStan takes as existing without checking that the class has it.",
            self::CallableUse => "`$tag` says how the function uses a callable, which PHPStan takes as true without checking the function's body.",
            self::Modifier => "`$tag` stands in for one of PHP's own modifiers, which PHP enforces at run time and the tag doesn't.",
            self::Purity => "`$tag` states purity, which PHPStan doesn't check as php-facts-proven-purity does, and PHPStan remembers the result of a call it takes as pure.",
            self::Throws => "`$tag` lists what the function throws, which PHPStan checks only against the function's own `throw` statements, not against the calls it makes.",
            self::ConditionalType => "`$tag` has a conditional type, and PHPStan checks the code that makes the value only against the union of its branches.",
            self::Phan => "`$tag` is Phan's spelling, which PHPStan reads for some tags and not others.",
            self::UntypedVar => "`$tag` {$place->description()} claims a type that PHPStan takes as true without checking it: an untyped property that nothing assigns reads as null.",
            self::Unknown => "`$tag` is not a tag PHPStan checks.",
            self::NotAllowedHere => "`$tag` is not a tag PHPStan checks {$place->description()}.",
        };
    }

    /**
     * The fix for the tag
     */
    public function tip(TagName $name, Place $place): string
    {
        return match ($this) {
            self::StatementVar => 'Take the tag off, and give the value its type where it is made: a declared return or parameter type, or a check PHP runs, such as `instanceof`.',
            self::Assert => 'Take the tag off, and return a typed value, or test the value with a check PHP runs, such as `instanceof`.',
            self::SelfOut => "Take the tag off, and return a new object of the new type instead of changing the receiver's.",
            self::MagicMember => 'Take the tag off, and declare the property or method.',
            self::CallableUse => "Take the tag off, since PHPStan doesn't check that the function does what it says.",
            self::Modifier => "Take the tag off, and use PHP's own `final` or `readonly`.",
            self::Purity => 'Take the tag off.',
            self::Throws => "Take the tag off, and say when the function throws in the comment's prose (\"Throws InvalidArgumentException when the rate is negative.\").",
            self::ConditionalType => 'Give each branch a function of its own, or use a template type (`@template T` with `@return T`).',
            self::Phan => 'Write it as ' . implode(' or ', array_map(static fn (string $tag): string => "`$tag`", self::phpstanSpellings($name->base, $place))) . '.',
            self::UntypedVar => 'Declare the native type, and keep the tag only where it narrows that type.',
            self::Unknown, self::NotAllowedHere => $place->allowedTagsTip(),
        };
    }

    /**
     * The plain and `@phpstan-` spellings of the tag that are allowed where it stands
     *
     * @return list<string>
     */
    private static function phpstanSpellings(string $base, Place $place): array
    {
        $spellings = [];

        foreach ([Prefix::Plain, Prefix::Phpstan] as $prefix) {
            $name = TagName::of($prefix, $base);

            if ($place->allows($name)) {
                $spellings[] = $name->written();
            }
        }

        return $spellings;
    }
}
