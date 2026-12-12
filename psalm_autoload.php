<?php

declare(strict_types=1);

/*
 * Psalm's autoloader: this shop's app/ and the framework, then the
 * helper files, which Psalm does not find by itself.
 */
require __DIR__ . '/vendor/codeigniter4/framework/system/Test/bootstrap.php';

$helperDirs = [
    __DIR__ . '/vendor/codeigniter4/framework/system/Helpers',
    __DIR__ . '/vendor/codeigniter4/settings/src/Helpers',
    __DIR__ . '/vendor/codeigniter4/shield/src/Helpers',
    // Helpers of every IgniterShop domain, loaded with helper('<name>')
    ...glob(__DIR__ . '/vendor/ignitershop/ignitershop/src/*/Helpers', GLOB_ONLYDIR) ?: [],
];

foreach ($helperDirs as $dir) {
    foreach (glob($dir . '/*_helper.php') ?: [] as $filePath) {
        require_once $filePath;
    }
}

unset($helperDirs, $dir, $filePath);
