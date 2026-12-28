<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\StatementVarTags;

function ids(): array
{
    return [1];
}

/** @var list<int> $plain */
$plain = ids();

/** @phpstan-var list<int> $phpstanForm */
$phpstanForm = ids();

/** @psalm-var list<int> $psalmForm */
$psalmForm = ids();

foreach (ids() as $id) {
    /** @var int $id */
    echo $id;
}
