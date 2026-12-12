<?php

declare(strict_types=1);

namespace Config;

/**
 * This shop's overrides of the config files. IgniterShop brings its own
 * (security, filters, CSP, sessions, mail, error pages) from
 * IgniterShop\Core\Config\Registrar; only what is specific to this shop
 * belongs here.
 *
 * Leave the starter files in app/Config as they are, so a framework upgrade
 * can replace them. A method is named after the config class it changes and
 * returns the properties to change. Arrays are merged with array_merge(): a
 * string key replaces that key as a whole, a list is appended to the
 * default. `php spark config:check <Name>` shows the result.
 *
 * Settings that differ per server (base URL, database, mail) go into .env
 * instead. A key set in .env wins over this file: CodeIgniter applies the
 * registrars first and .env after them, so a value here has no effect while
 * .env sets the same key.
 */
class Registrar
{
    /**
     * The shop's language and time zone. `defaultLocale` is the language
     * without a URL prefix; `supportedLocales` is appended to the default
     * ['en']. For a Slovak shop that also speaks English:
     *
     *     'defaultLocale'    => 'sk',
     *     'supportedLocales' => ['sk'],
     *
     * More languages are switched on in the admin, Settings › Languages.
     *
     * Set the language before the first `php spark app:init`: it seeds the
     * legal pages, payment and shipping methods in the language valid then,
     * and a later app:init does not touch existing records.
     *
     * @return array<string, mixed>
     */
    public static function App(): array
    {
        return [
            'defaultLocale' => 'en',
            'appTimezone'   => 'UTC',
        ];
    }

    /*
     * More examples (see the IgniterShop documentation, "Configuration"):
     *
     * The seller's home country, the default of the seller settings and the
     * country the checkout preselects:
     *
     *     public static function Seller(): array
     *     {
     *         return ['countryCode' => 'DE'];
     *     }
     *
     * Countries the shop delivers to, in this order in the address forms:
     *
     *     public static function Checkout(): array
     *     {
     *         return ['countries' => ['DE', 'AT']];
     *     }
     *
     * Base data of this shop, seeded by `php spark app:init` after the
     * platform's:
     *
     *     public static function Install(): array
     *     {
     *         return ['seeders' => [\App\Database\Seeds\ShopDefaults::class]];
     *     }
     */
}
