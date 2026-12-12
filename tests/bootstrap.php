<?php

declare(strict_types=1);

use Config\Database;

/*
 * The tests run in this shop's real app/: the framework's test bootstrap,
 * not the throwaway app IgniterShop's src/Testing builds for a package
 * tested on its own.
 *
 * Settings kept in .env for local work (a payment or carrier mock, the
 * search engine, ...) apply to the tests too. To start from the defaults of
 * the config classes instead, drop them here, for example:
 *
 *     IgniterShop\Testing\LocalEnv::forget('comgate', 'search');
 */
require __DIR__ . '/../vendor/codeigniter4/framework/system/Test/bootstrap.php';

$tests = config(Database::class)->tests;

if ($tests['DBDriver'] !== 'MySQLi' || $tests['database'] === ':memory:') {
    fwrite(STDERR, "The tests need MariaDB or MySQL: set database_tests_hostname, _port, _database, _username and _password in the environment.\n");

    exit(1);
}

unset($tests);
