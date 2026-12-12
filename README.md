# IgniterShop skeleton

A new shop on [IgniterShop](https://github.com/ignitershop/ignitershop), the e-commerce platform for CodeIgniter 4: storefront, cart, checkout, orders, invoices, payments, shipping and an admin, in the platform's neutral default theme. This is a CodeIgniter 4.7 application with IgniterShop wired in; everything that makes it your shop (theme, name, language, add-ons) is yours to change.

## Requirements

- PHP 8.4 or newer with the extensions `ctype`, `dom`, `fileinfo`, `gd`, `iconv`, `intl`, `mbstring`, `mysqli`, `openssl` and `xmlwriter`
- Composer 2 (no Node)
- MariaDB 10.6 or newer, or MySQL 8.0.21 or newer, and an empty database for the shop

The storefront CSS is built with the Tailwind standalone CLI that IgniterShop installs as `vendor/bin/tailwind` (Linux and macOS, x64 and arm64); it downloads a pinned, checksum-verified release on first use.

## Quick start

```bash
composer create-project ignitershop/skeleton myshop
cd myshop
```

`create-project` copies `env` to `.env` and writes a new encryption key into it. Open `.env` and set the database connection (`database.default.*`); the defaults run the shop locally in development on `http://localhost:8080/`.

Before the first `app:init`, set the shop's language and time zone in `app/Config/Registrar.php` (`App()`) and require the country pack, if you use one (see [Country packs and add-ons](#country-packs-and-add-ons)). `app:init` seeds the legal pages, payment and shipping methods in the language valid at that moment, and the country pack brings their texts in its language; a later `app:init` does not change records that exist, so switching the language afterwards leaves the seeded texts in the old one.

A key set in `.env` wins over `app/Config/Registrar.php` (CodeIgniter applies the registrars first and `.env` after them), so keep each setting in one of the two. Then:

```bash
php spark app:init       # publish the assets, create the tables, seed the base data
php spark serve          # http://localhost:8080/
```

The storefront is at `/`, the admin at `/admin`. In development on `dev.host` (`localhost` in `.env`), `app:init` also creates three dev users, `superadmin`, `admin` and `customer` (password `password123`), and the login page signs you in as any of them with one click. They never exist in production.

`app:init` is safe to run again, on every deploy too.

## The first admin

On a server (`CI_ENVIRONMENT = production`) there are no dev users. Create the first superadmin with:

```bash
php spark staff:create you@example.com
```

It prints a one-time password. Staff sign in with their password and a code sent to their e-mail, so set up e-mail first (`email.*` in `.env`); the first login then asks for a new password. Further staff are invited from the admin, under Staff.

In the admin, fill in Settings (shop name and logo, seller details, address, bank account, menu, home page), set the tax rates under Settings › VAT rates (without a country pack the shop starts with one class at 0 %), replace the placeholder legal pages and add the products.

## Your shop

| What | Where |
|---|---|
| Name, logo, seller | the admin, Settings › Shop and Settings › Seller (or `shop.name`, `shop.logo` in `.env`) |
| Look | `resources/css/theme.css`: colours, fonts and theme switches over the default theme; then `composer css:build` (`composer css:watch` while you work) |
| Language and time zone | `app/Config/Registrar.php`, `App()` |
| Other settings | `.env` (`<config>.<property>`) or a method of `app/Config/Registrar.php`; never edit the starter files in `app/Config`, so framework upgrades can replace them |
| Own pages | routes in `app/Config/Routes.php`, controllers extending `App\Controllers\BaseController` |
| Own scheduled jobs | `app/Config/Tasks.php`, after `parent::init()` |

Until the shop builds its own CSS, `php spark publish` (part of `app:init`) puts IgniterShop's prebuilt default storefront CSS in `public/assets/css/shop.css`; `composer css:build` replaces it with yours, and later publishes keep yours.

## Country packs and add-ons

IgniterShop assumes no country. A country pack brings the tax rates, payment QR codes, holidays, business identifiers and legal texts of one country, and add-ons bring integrations such as a payment gateway, a carrier or a search engine. Each is a Composer package that registers itself; after installing one, run `php spark app:init` again (the Slovak country pack and the add-ons are not published yet; they follow after IgniterShop 0.1):

```bash
composer require ignitershop/country-sk     # Slovakia
composer require ignitershop/comgate        # Comgate payments
composer require ignitershop/packeta        # Packeta pickup points and delivery
composer require ignitershop/meilisearch    # Meilisearch search engine
php spark app:init
```

An add-on with storefront views also needs its line in `resources/css/shop.css` (see its README), then `composer css:build`.

## Tests and checks

The skeleton comes with the checks IgniterShop and its add-ons use, with the shared rules from `vendor/ignitershop/ignitershop/src/Testing` (coding standard, PHPStan, Rector):

```bash
composer ci        # composer.json normalized, tests, coding standard, static analysis
composer test      # PHPUnit only (tests/)
composer cs-fix    # fix the coding standard
composer rector-fix
```

The tests run in this shop's own `app/` and need MariaDB or MySQL, as IgniterShop's `DatabaseTestCase` does not run on SQLite. Give them an empty database in the environment, in the underscore form (Composer drops variable names with a dot, and `database.tests.*` in `.env` would win over everything):

```bash
export database_tests_hostname=127.0.0.1 database_tests_database=myshop_test \
       database_tests_username=root database_tests_password=
composer ci
```

`tests/App/AppConfigTest.php` is a first example; add the shop's own checks next to it. A test that needs the database extends `IgniterShop\Testing\DatabaseTestCase`.

## Going live

- `CI_ENVIRONMENT = production`, `app.baseURL` with HTTPS, `app.allowedHostnames`, `app.forceGlobalSecureRequests = true` in `.env`
- the web server's document root is `public/`; `writable/` must be writable by PHP
- e-mail through a real SMTP server (`email.*` in `.env`, or Settings › E-mail)
- cron running `php spark tasks:run` every minute (switch the scheduler on once with `php spark tasks:enable`), and a queue worker for e-mails, `php spark queue:work emails` (a search add-on adds `search`)
- on every deploy: `composer install --no-dev`, `composer css:build`, `php spark app:init`

## Documentation

The IgniterShop documentation covers the rest: [Building a shop](https://github.com/ignitershop/ignitershop/blob/develop/docs/building-a-shop.md), [Themes](https://github.com/ignitershop/ignitershop/blob/develop/docs/themes.md), [Configuration](https://github.com/ignitershop/ignitershop/blob/develop/docs/configuration.md), [Country packs](https://github.com/ignitershop/ignitershop/blob/develop/docs/country-packs.md) and [Add-ons](https://github.com/ignitershop/ignitershop/blob/develop/docs/add-ons.md).

## Licence

The skeleton is released under the MIT licence, see [LICENSE](LICENSE). The shop you build from it is yours: replace this README and the licence as you like.
