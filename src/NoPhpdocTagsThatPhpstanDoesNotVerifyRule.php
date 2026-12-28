<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify;

use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\FileNode;
use PHPStan\PhpDocParser\Lexer\Lexer;
use PHPStan\PhpDocParser\Parser\PhpDocParser;
use PHPStan\PhpDocParser\Parser\TokenIterator;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports every PHPDoc tag but those PHPStan checks where the tag stands, and a few that only
 * document: a tag PHPStan takes as true without checking it can give a false type. Reports a
 * conditional type in any tag, and a `@var` tag on a property or promoted parameter with no
 * native type.
 *
 * @implements Rule<FileNode>
 */
final readonly class NoPhpdocTagsThatPhpstanDoesNotVerifyRule implements Rule
{
    public function __construct(
        private Lexer $lexer,
        private PhpDocParser $phpDocParser,
    ) {
    }

    #[Override]
    public function getNodeType(): string
    {
        return FileNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $errors = [];

        foreach (DocComments::in($node->getNodes()) as $comment) {
            array_push($errors, ...$this->errorsIn($comment));
        }

        return $errors;
    }

    /**
     * @return list<IdentifierRuleError>
     */
    private function errorsIn(PlacedComment $comment): array
    {
        $phpDoc = $this->phpDocParser->parse(new TokenIterator($this->lexer->tokenize($comment->text)));
        $errors = [];

        foreach ($phpDoc->getTags() as $tag) {
            $violation = Violation::of($tag, $comment->place);

            if ($violation === null) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message($violation->message($tag->name, $comment->place))
                ->line($comment->line)
                ->tip($violation->tip(TagName::parse($tag->name), $comment->place))
                ->identifier($violation->identifier())
                ->build();
        }

        return $errors;
    }
}
