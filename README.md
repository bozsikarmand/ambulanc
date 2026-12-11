**English** · [Magyar](README.hu.md)

# Ambulanc (Laravel rewrite)

A restarted, Laravel-based version of the Ambulanc web application. Ambulanc was a volunteer and animal-transport management site for a wildlife rescue foundation. This repository was started in January 2021 as "the newest iteration of the Ambulanc project", after the 2019 internship version (see `ambulanc2` / `ambulanc-gyak`).

## Status

Archived. Development stopped after one week (22–28 January 2021). Only the user onboarding part was built. The last eight commits only edit `testfile.txt`.

## What it does

- Registration, login, e-mail verification and profile management from Laravel Jetstream (Livewire stack) and Fortify.
- The `users` table is extended with first, middle and last name, landline and mobile number, and a `status` column (migration `2021_01_22_120813_add_required_columns_to_users_table.php`).
- The dashboard welcome page guides new users through a three-step identification process, with screenshots in `public/img/`.
- When a user completes the profile for the first time, the status is set to 2, the user is logged out and a flash message says the account is waiting for administrator approval (`app/Actions/Fortify/UpdateUserProfileInformation.php`).

There is no administrator approval screen and no animal or transport handling in this version. The user interface is in English and Hungarian (added in 2026, see [Languages](#languages)).

## Tech stack

- PHP ^7.3 | ^8.0, Laravel 8.12
- Laravel Jetstream 2 (Livewire 2), Fortify, Sanctum, `mattlibera/livewire-flash`
- Tailwind CSS 2, Alpine.js 2, Laravel Mix 6
- MySQL (per `.env.example`), database session driver

## Layout

Standard Laravel 8 skeleton. The project-specific parts are:

| Path | Content |
| :--- | :------ |
| `app/Actions/Fortify/` | Registration and profile update logic |
| `database/migrations/2021_01_22_*` | Sessions table and extra user columns |
| `resources/views/vendor/jetstream/components/welcome.blade.php` | Onboarding steps |
| `resources/views/auth/login.blade.php` | Flash message after automatic logout |
| `config/livewire-flash.php` | Flash message configuration |
| `public/img/` | Guide images |

## Running (historical)

Tested on 11 December 2026 with **PHP 8.0** (the locked dependencies do not install on PHP 8.1 or later). SQLite works for a quick local run (`DB_CONNECTION=sqlite`); the original setup used MySQL.

```sh
composer install
npm install && npm run dev
cp .env.example .env      # set the MySQL connection
php artisan key:generate
php artisan migrate
php artisan serve
```

Tests use an in-memory SQLite database (`phpunit.xml`): `php artisan test` (39 tests, 3 skipped).

## Languages

The interface is available in English (default) and Hungarian. Hungarian texts are in `resources/lang/hu.json` and `resources/lang/hu/*.php` (validation, authentication, password reset, pagination), and the Terms of Service and Privacy Policy placeholders in `resources/markdown/*.hu.md`.

- `APP_LOCALE` in `.env` sets the default language (`en` or `hu`).
- Every page has an `English · Magyar` switch (top right, and in the user menu). It calls `/locale/{en|hu}`, which stores the choice in the session; the `SetLocale` middleware applies it on each request.
- `tests/Feature/LocaleTest.php` covers the switch.

The pre-existing feature tests that create users fail on a clean checkout, because `UserFactory` still sets the `name` column that the custom migration replaced. This is unrelated to the language work and was not changed.

## Licence

There is no LICENSE file. The `"license": "MIT"` field in `composer.json` comes from the Laravel skeleton and does not cover the project code. All rights reserved.

## Author

Armand Viktor Bozsik
