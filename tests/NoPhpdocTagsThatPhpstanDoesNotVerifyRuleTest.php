<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests;

use IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\NoPhpdocTagsThatPhpstanDoesNotVerifyRule;
use Override;
use PHPStan\PhpDocParser\Lexer\Lexer;
use PHPStan\PhpDocParser\Parser\PhpDocParser;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoPhpdocTagsThatPhpstanDoesNotVerifyRule>
 */
final class NoPhpdocTagsThatPhpstanDoesNotVerifyRuleTest extends RuleTestCase
{
    private const string DOCUMENTATION_TAGS = '`@deprecated`, `@not-deprecated`, `@internal`, `@api`, `@no-named-arguments`, `@see`, `@link`, `@since` and `@todo`';

    private const string PREFIXES = ', each also with a `@phpstan-` or `@psalm-` prefix';

    private const string TAKE_IT_OFF = "Take the tag off, or say it in the comment's prose. ";

    private const string ON_A_FUNCTION = 'on a function or method';

    private const string ON_A_CLOSURE = 'on a closure or arrow function';

    private const string ON_A_CLASS = 'on a class, interface, trait or enum';

    private const string ON_A_STATEMENT = 'on a statement or expression';

    private const string ON_A_CLASS_CONSTANT = 'on a class constant';

    private const string ON_A_TYPED_PROPERTY = 'on a property with a native type';

    private const string ON_OTHER_CODE = 'on this part of the code';

    private const string FUNCTION_TIP = self::TAKE_IT_OFF . 'Allowed ' . self::ON_A_FUNCTION . ': `@param`, `@return`, `@param-out`, `@template`, `@template-covariant` and `@template-contravariant`' . self::PREFIXES . '; and ' . self::DOCUMENTATION_TAGS . '.';

    private const string CLASS_TIP = self::TAKE_IT_OFF . 'Allowed ' . self::ON_A_CLASS . ': `@template`, `@template-covariant`, `@template-contravariant` and `@consistent-constructor`' . self::PREFIXES . '; `@extends`, `@template-extends`, `@phpstan-extends`, `@implements`, `@template-implements`, `@phpstan-implements`, `@phpstan-type`, `@psalm-type`, `@phpstan-import-type`, `@psalm-import-type`, `@phpstan-sealed`, `@psalm-inheritors`, `@phpstan-require-extends`, `@phpstan-require-implements`, `@psalm-require-extends` and `@psalm-require-implements`; and ' . self::DOCUMENTATION_TAGS . '.';

    private const string TRAIT_USE_TIP = self::TAKE_IT_OFF . 'Allowed on a trait use: `@use`, `@template-use` and `@phpstan-use`; and ' . self::DOCUMENTATION_TAGS . '.';

    private const string STATEMENT_TIP = self::TAKE_IT_OFF . 'Allowed ' . self::ON_A_STATEMENT . ': only ' . self::DOCUMENTATION_TAGS . '.';

    private const string CLASS_CONSTANT_TIP = self::TAKE_IT_OFF . 'Allowed ' . self::ON_A_CLASS_CONSTANT . ': `@var`' . self::PREFIXES . '; and ' . self::DOCUMENTATION_TAGS . '.';

    private const string TYPED_PROPERTY_TIP = self::TAKE_IT_OFF . 'Allowed ' . self::ON_A_TYPED_PROPERTY . ': `@var`' . self::PREFIXES . '; and ' . self::DOCUMENTATION_TAGS . '.';

    private const string CLOSURE_TIP = self::TAKE_IT_OFF . 'Allowed ' . self::ON_A_CLOSURE . ': only ' . self::DOCUMENTATION_TAGS . '.';

    private const string OTHER_CODE_TIP = self::TAKE_IT_OFF . 'Allowed ' . self::ON_OTHER_CODE . ': only ' . self::DOCUMENTATION_TAGS . '.';

    private const string STATEMENT_VAR_TIP = 'Take the tag off, and give the value its type where it is made: a declared return or parameter type, or a check PHP runs, such as `instanceof`.';

    private const string ASSERT_TIP = 'Take the tag off, and return a typed value, or test the value with a check PHP runs, such as `instanceof`.';

    private const string SELF_OUT_TIP = "Take the tag off, and return a new object of the new type instead of changing the receiver's.";

    private const string MAGIC_MEMBER_TIP = 'Take the tag off, and declare the property or method.';

    private const string CALLABLE_TIP = "Take the tag off, since PHPStan doesn't check that the function does what it says.";

    private const string MODIFIER_TIP = "Take the tag off, and use PHP's own `final` or `readonly`.";

    private const string PURITY_TIP = 'Take the tag off.';

    private const string THROWS_TIP = "Take the tag off, and say when the function throws in the comment's prose (\"Throws InvalidArgumentException when the rate is negative.\").";

    private const string CONDITIONAL_TIP = 'Give each branch a function of its own, or use a template type (`@template T` with `@return T`).';

    private const string UNTYPED_VAR_TIP = 'Declare the native type, and keep the tag only where it narrows that type.';

    public function test_each_function_tag_is_allowed_in_each_form_on_a_function_and_a_method(): void
    {
        $this->analyse([__DIR__ . '/data/function-tags.php'], []);
    }

    public function test_a_var_tag_is_allowed_in_each_form_on_a_typed_property_a_class_constant_and_a_typed_promoted_parameter(): void
    {
        $this->analyse([__DIR__ . '/data/declaration-var-tags.php'], []);
    }

    public function test_each_class_tag_is_allowed_in_each_spelling_phpstan_reads_on_a_class_interface_trait_and_enum_and_each_use_tag_on_a_trait_use(): void
    {
        $this->analyse([__DIR__ . '/data/class-tags.php'], []);
    }

    public function test_each_documentation_tag_is_allowed_everywhere(): void
    {
        $this->analyse([__DIR__ . '/data/documentation-tags.php'], []);
    }

    public function test_a_function_tag_on_a_closure_or_arrow_function_whose_phpdoc_phpstan_does_not_read_is_reported_and_a_documentation_tag_is_allowed(): void
    {
        $errors = [];

        foreach ([5 => '', 18 => 'phpstan-', 31 => 'psalm-', 44 => '', 53 => 'phpstan-', 62 => 'psalm-'] as $line => $prefix) {
            foreach (['template', 'template-covariant', 'template-contravariant', 'param', 'param-out', 'return'] as $tag) {
                $errors[] = [self::notAllowedOnAClosure("@$prefix$tag"), $line, self::CLOSURE_TIP];
            }
        }

        $errors[] = [self::notAllowedOnAClosure('@param'), 71, self::CLOSURE_TIP];
        $errors[] = [self::notAllowedOnAClosure('@return'), 71, self::CLOSURE_TIP];
        $errors[] = [self::notAllowedOnAClosure('@return'), 76, self::CLOSURE_TIP];

        $this->analyse([__DIR__ . '/data/closure-tags.php'], $errors);
    }

    public function test_a_var_tag_on_a_statement_is_reported_in_each_form(): void
    {
        $this->analyse([__DIR__ . '/data/statement-var-tags.php'], [
            [self::statementVar('@var'), 10, self::STATEMENT_VAR_TIP],
            [self::statementVar('@phpstan-var'), 13, self::STATEMENT_VAR_TIP],
            [self::statementVar('@psalm-var'), 16, self::STATEMENT_VAR_TIP],
            [self::statementVar('@var'), 20, self::STATEMENT_VAR_TIP],
        ]);
    }

    public function test_each_asserted_tag_is_reported_with_its_fix(): void
    {
        $assert = static fn (string $tag): string => "`$tag` tells PHPStan a type that it takes as true without checking the function's body against it.";
        $selfOut = static fn (string $tag): string => "`$tag` changes the receiver's type, which PHPStan takes as true without checking the method's body against it.";
        $magic = static fn (string $tag): string => "`$tag` declares a member that PHPStan takes as existing without checking that the class has it.";
        $callable = static fn (string $tag): string => "`$tag` says how the function uses a callable, which PHPStan takes as true without checking the function's body.";
        $modifier = static fn (string $tag): string => "`$tag` stands in for one of PHP's own modifiers, which PHP enforces at run time and the tag doesn't.";
        $purity = static fn (string $tag): string => "`$tag` states purity, which PHPStan doesn't check as php-facts-proven-purity does, and PHPStan remembers the result of a call it takes as pure.";

        $this->analyse([__DIR__ . '/data/asserted-tags.php'], [
            [$assert('@phpstan-assert'), 7, self::ASSERT_TIP],
            [$assert('@psalm-assert-if-true'), 7, self::ASSERT_TIP],
            [$assert('@assert-if-false'), 7, self::ASSERT_TIP],
            [$selfOut('@phpstan-self-out'), 22, self::SELF_OUT_TIP],
            [$selfOut('@this-out'), 22, self::SELF_OUT_TIP],
            [$magic('@property'), 31, self::MAGIC_MEMBER_TIP],
            [$magic('@property-read'), 31, self::MAGIC_MEMBER_TIP],
            [$magic('@phpstan-property-write'), 31, self::MAGIC_MEMBER_TIP],
            [$magic('@method'), 31, self::MAGIC_MEMBER_TIP],
            [$magic('@mixin'), 31, self::MAGIC_MEMBER_TIP],
            [$callable('@param-closure-this'), 42, self::CALLABLE_TIP],
            [$callable('@param-immediately-invoked-callable'), 42, self::CALLABLE_TIP],
            [$callable('@phpstan-param-later-invoked-callable'), 42, self::CALLABLE_TIP],
            [$callable('@invokes'), 42, self::CALLABLE_TIP],
            [$modifier('@final'), 52, self::MODIFIER_TIP],
            [$modifier('@readonly'), 52, self::MODIFIER_TIP],
            [$modifier('@psalm-immutable'), 52, self::MODIFIER_TIP],
            [$modifier('@phpstan-allow-private-mutation'), 59, self::MODIFIER_TIP],
            [$modifier('@phpstan-readonly-allow-private-mutation'), 59, self::MODIFIER_TIP],
            [$purity('@phpstan-all-methods-pure'), 66, self::PURITY_TIP],
            [$purity('@phpstan-all-methods-impure'), 66, self::PURITY_TIP],
            [$purity('@pure'), 72, self::PURITY_TIP],
            [$purity('@phpstan-impure'), 72, self::PURITY_TIP],
            [$purity('@psalm-pure-unless-callable-is-impure'), 72, self::PURITY_TIP],
            [$purity('@phpstan-pure-unless-parameter-passed'), 72, self::PURITY_TIP],
            [$purity('@phpstan-side-effect-free'), 72, self::PURITY_TIP],
            ["`@throws` lists what the function throws, which PHPStan checks only against the function's own `throw` statements, not against the calls it makes.", 90, self::THROWS_TIP],
        ]);
    }

    public function test_a_conditional_type_anywhere_in_a_tag_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/conditional-types.php'], [
            [self::conditional('@return'), 5, self::CONDITIONAL_TIP],
            [self::conditional('@param-out'), 8, self::CONDITIONAL_TIP],
            [self::conditional('@param'), 8, self::CONDITIONAL_TIP],
            [self::conditional('@var'), 21, self::CONDITIONAL_TIP],
            [self::conditional('@phpstan-type'), 25, self::CONDITIONAL_TIP],
        ]);
    }

    public function test_a_var_tag_on_a_property_or_promoted_parameter_with_no_native_type_is_reported(): void
    {
        $this->analyse([__DIR__ . '/data/untyped-var-tags.php'], [
            ['`@var` on a property with no native type claims a type that PHPStan takes as true without checking it: an untyped property that nothing assigns reads as null.', 7, self::UNTYPED_VAR_TIP],
            ['`@phpstan-var` on a promoted constructor parameter with no native type claims a type that PHPStan takes as true without checking it: an untyped property that nothing assigns reads as null.', 11, self::UNTYPED_VAR_TIP],
        ]);
    }

    public function test_a_phan_tag_is_reported_with_the_spellings_allowed_where_it_stands_or_as_the_tag_it_spells(): void
    {
        $phan = static fn (string $tag): string => "`$tag` is Phan's spelling, which PHPStan reads for some tags and not others.";

        $this->analyse([__DIR__ . '/data/phan-tags.php'], [
            [$phan('@phan-var'), 7, 'Write it as `@var` or `@phpstan-var`.'],
            [$phan('@phan-param'), 10, 'Write it as `@param` or `@phpstan-param`.'],
            ["`@phan-assert` tells PHPStan a type that it takes as true without checking the function's body against it.", 10, self::ASSERT_TIP],
            [self::statementVar('@phan-var'), 16, self::STATEMENT_VAR_TIP],
            [$phan('@phan-sealed'), 21, 'Write it as `@phpstan-sealed`.'],
        ]);
    }

    public function test_an_allowed_tag_where_it_does_not_stand_allowed_and_an_unknown_tag_are_reported_with_the_tags_allowed_there(): void
    {
        $notHere = static fn (string $tag, string $place): string => "`$tag` is not a tag PHPStan checks $place.";
        $unknown = static fn (string $tag): string => "`$tag` is not a tag PHPStan checks.";

        $this->analyse([__DIR__ . '/data/misplaced-and-unknown-tags.php'], [
            [$notHere('@var', self::ON_A_FUNCTION), 5, self::FUNCTION_TIP],
            [$notHere('@extends', self::ON_A_FUNCTION), 5, self::FUNCTION_TIP],
            [$notHere('@param', self::ON_A_STATEMENT), 11, self::STATEMENT_TIP],
            [$unknown('@sealed'), 15, self::CLASS_TIP],
            [$unknown('@phpstan-inheritors'), 15, self::CLASS_TIP],
            [$unknown('@psalm-internal'), 15, self::CLASS_TIP],
            [$unknown('@phpstan-deprecated'), 15, self::CLASS_TIP],
            [$unknown('@author'), 15, self::CLASS_TIP],
            [$unknown('@covers'), 15, self::CLASS_TIP],
            [$unknown('@inheritDoc'), 15, self::CLASS_TIP],
            [$unknown('@type'), 15, self::CLASS_TIP],
            [$unknown('@import-type'), 15, self::CLASS_TIP],
            [$unknown('@psalm-extends'), 15, self::CLASS_TIP],
            [$unknown('@phpstan-template-extends'), 15, self::CLASS_TIP],
            [$unknown('@psalm-implements'), 15, self::CLASS_TIP],
            [$unknown('@psalm-template-implements'), 15, self::CLASS_TIP],
            [$notHere('@template', self::ON_A_TYPED_PROPERTY), 32, self::TYPED_PROPERTY_TIP],
            [$notHere('@return', self::ON_A_CLASS_CONSTANT), 35, self::CLASS_CONSTANT_TIP],
            [$notHere('@use', self::ON_A_FUNCTION), 38, self::FUNCTION_TIP],
            [$unknown('@psalm-use'), 43, self::TRAIT_USE_TIP],
            [$unknown('@phpstan-template-use'), 43, self::TRAIT_USE_TIP],
            [$notHere('@var', self::ON_OTHER_CODE), 50, self::OTHER_CODE_TIP],
        ]);
    }

    public function test_a_comment_that_several_nodes_carry_is_reported_once(): void
    {
        $this->analyse([__DIR__ . '/data/one-comment.php'], [
            ['`@unknown` is not a tag PHPStan checks.', 5, self::STATEMENT_TIP],
            ['`@unknown` is not a tag PHPStan checks.', 8, self::STATEMENT_TIP],
        ]);
    }

    #[Override]
    protected function getRule(): Rule
    {
        $container = self::getContainer();

        return new NoPhpdocTagsThatPhpstanDoesNotVerifyRule($container->getByType(Lexer::class), $container->getByType(PhpDocParser::class));
    }

    private static function notAllowedOnAClosure(string $tag): string
    {
        return "`$tag` is not a tag PHPStan checks " . self::ON_A_CLOSURE . '.';
    }

    private static function statementVar(string $tag): string
    {
        return "`$tag` on a statement or expression claims a type that PHPStan takes as true without checking it.";
    }

    private static function conditional(string $tag): string
    {
        return "`$tag` has a conditional type, and PHPStan checks the code that makes the value only against the union of its branches.";
    }
}
