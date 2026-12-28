<?php

namespace IanFlanagan\PhpstanRules\NoPhpdocTagsThatPhpstanDoesNotVerify\Tests\data\OneComment;

/** @unknown */
$count = 1 + 2;

echo strlen(/** @unknown */ 'text');
