<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    // The rules IgniterShop and its packages share
    $rectorConfig->import(__DIR__ . '/vendor/ignitershop/ignitershop/src/Testing/rector.php');

    $rectorConfig->paths([
        __DIR__ . '/app/',
        __DIR__ . '/tests/',
    ]);

    $rectorConfig->autoloadPaths([
        __DIR__ . '/vendor/autoload.php',
    ]);

    // This shop's app/, not the throwaway one of a package on its own
    $rectorConfig->bootstrapFiles([
        __DIR__ . '/vendor/codeigniter4/framework/system/Test/bootstrap.php',
    ]);

    $rectorConfig->skip([
        __DIR__ . '/app/Config',
        __DIR__ . '/app/Views',
    ]);
};
