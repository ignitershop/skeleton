<?php

use PhpCsFixer\Finder;

$finder = Finder::create()
    ->files()
    ->in([
        __DIR__ . '/app/',
        __DIR__ . '/tests/',
    ])
    ->exclude([
        'build',
        'Views',
    ])
    ->append([
        __FILE__,
        __DIR__ . '/rector.php',
        __DIR__ . '/psalm_autoload.php',
    ]);

// The coding standard IgniterShop and its packages share
return (require __DIR__ . '/vendor/ignitershop/ignitershop/src/Testing/php-cs-fixer.php')($finder);
