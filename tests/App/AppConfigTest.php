<?php

declare(strict_types=1);

namespace Tests\App;

use CodeIgniter\Test\CIUnitTestCase;
use Config\App;

/**
 * What this shop defines on top of IgniterShop. A first example: replace
 * it with the shop's own checks (its language, brand, add-ons, routes).
 *
 * @internal
 */
final class AppConfigTest extends CIUnitTestCase
{
    public function testTheDefaultLanguageIsSupported(): void
    {
        $app = config(App::class);

        $this->assertContains($app->defaultLocale, $app->supportedLocales);
    }
}
