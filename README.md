# phpstan-no-phpdoc-tags-that-phpstan-does-not-verify

A PHPStan rule that reports every PHPDoc tag except the ones PHPStan checks. PHPStan takes some tags as true without holding the code that makes the value to them, so a type it gives can be false; it doesn't read others at all. The rule is an allowlist, so a tag PHPStan adds in a later release is reported until the list names it.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-phpdoc-tags-that-phpstan-does-not-verify
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the rule is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-phpdoc-tags-that-phpstan-does-not-verify/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.1+.

## What it allows

Each doc comment (`/** */`) is judged by where it stands: the outermost node php-parser gives it to. Each tag is allowed only in the spellings listed, the ones PHPStan reads.

| Where | Allowed |
|---|---|
| A function or method | `@param`, `@return`, `@param-out`, `@template`, `@template-covariant`, `@template-contravariant`, each also with a `@phpstan-` or `@psalm-` prefix |
| A property or promoted constructor parameter with a native type, or a class constant | `@var`, `@phpstan-var`, `@psalm-var` |
| A class, interface, trait or enum | `@template`, `@template-covariant`, `@template-contravariant`, `@consistent-constructor`, each also with a `@phpstan-` or `@psalm-` prefix; `@extends`, `@template-extends`, `@phpstan-extends`, `@implements`, `@template-implements`, `@phpstan-implements`, `@phpstan-type`, `@psalm-type`, `@phpstan-import-type`, `@psalm-import-type`, `@phpstan-sealed`, `@psalm-inheritors`, `@phpstan-require-extends`, `@phpstan-require-implements`, `@psalm-require-extends`, `@psalm-require-implements` |
| A trait use | `@use`, `@template-use`, `@phpstan-use` |
| Anywhere | `@deprecated`, `@not-deprecated`, `@internal`, `@api`, `@no-named-arguments`, `@see`, `@link`, `@since`, `@todo` |

A closure or arrow function takes only the tags allowed anywhere: PHPStan reads no closure's PHPDoc.

## What it reports

Each tag is reported on its own, on the comment's first line, with a tip that is the fix. Identifiers start `noPhpdocTagsThatPhpstanDoesNotVerify.`.

| Identifier | Reports | Fix |
|---|---|---|
| `varOnStatement` | `@var` on a statement or expression | Give the value its type where it is made: a declared return or parameter type, or a check PHP runs, such as `instanceof` |
| `varOnUntyped` | `@var` on a property or promoted parameter with no native type, which reads as null where nothing assigns it | Declare the native type |
| `assertTag` | `@assert`, `@assert-if-true`, `@assert-if-false` | Return a typed value, or test with a check PHP runs |
| `selfOutTag` | `@self-out`, `@this-out` | Return a new object of the new type instead of changing the receiver's |
| `magicMemberTag` | `@property`, `@property-read`, `@property-write`, `@method`, `@mixin` | Declare the property or method |
| `callableUseTag` | `@param-closure-this`, `@param-immediately-invoked-callable`, `@param-later-invoked-callable`, `@invokes` | Take the tag off: PHPStan doesn't check that the function does what it says |
| `modifierTag` | `@final`, `@readonly`, `@immutable`, `@allow-private-mutation`, `@readonly-allow-private-mutation` | Use PHP's own `final` or `readonly` |
| `purityTag` | `@pure`, `@impure`, `@all-methods-pure`, `@all-methods-impure`, `@pure-unless-callable-is-impure`, `@pure-unless-parameter-passed`, `@side-effect-free` | Take the tag off: PHPStan remembers a pure call's result, and doesn't check purity as php-facts-proven-purity does |
| `throwsTag` | `@throws` | Say when the function throws in the comment's prose. PHPStan checks `@throws` only against the function's own `throw` statements, so a `@throws void` function that calls one that throws makes PHPStan call a real `catch` dead |
| `conditionalType` | A conditional type, `(T is int ? A : B)` or `($x is int ? A : B)`, at any depth of an otherwise allowed tag | Give each branch a function of its own, or use a template type: PHPStan holds the code that makes the value only to the union of the branches |
| `phanTag` | A `@phan-` tag whose plain or `@phpstan-` spelling is allowed where it stands | Write that spelling |
| `unknownTag` | A tag allowed nowhere, in the spelling written | Take it off, or say it in prose; the tip lists the tags allowed where it stands |
| `tagNotAllowedHere` | A tag allowed elsewhere, such as `@param` on a statement or `@var` on a function | The same |

Each prefixed spelling of a reported tag is reported the same way, a `@phan-` one among them where no spelling of it is allowed.

```php
/** @return ($x is int ? non-empty-list<string> : list<string>) */   // reported
function rows(int|string $x): array
{
    return [];
}
```

> `@return` has a conditional type, and PHPStan checks the code that makes the value only against the union of its branches.
>
> Give each branch a function of its own, or use a template type (`@template T` with `@return T`).

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan and PHPUnit, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The tests in `tests/` are built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
