<?php

declare(strict_types=1);

namespace Config;

use IgniterShop\Core\Config\BaseTasks;

/**
 * IgniterShop's scheduled jobs. Jobs of this shop go into init(), after
 * parent::init(); cron runs `php spark tasks:run` every minute.
 */
class Tasks extends BaseTasks
{
}
