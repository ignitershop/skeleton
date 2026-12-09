<?php

declare(strict_types=1);

namespace App\Controllers;

use IgniterShop\Core\Controllers\BaseController as PlatformController;

/**
 * The framework and packages (Shield's login and registration controllers)
 * extend App\Controllers\BaseController by convention; it is IgniterShop's
 * base controller. Behaviour every controller of this shop needs goes here.
 */
abstract class BaseController extends PlatformController
{
}
