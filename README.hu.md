[English](README.md) · **Magyar**

# Ambulanc (Laravel-újraírás)

Az Ambulanc webalkalmazás újrakezdett, Laravel-alapú változata. Az Ambulanc egy vadmentő alapítvány önkénteseinek és állatszállításainak kezelésére készült oldal. Ez a repó 2021 januárjában indult „az Ambulanc projekt legújabb iterációjaként”, a 2019-es szakmai gyakorlatos változat (`ambulanc2` / `ambulanc-gyak`) után.

## Állapot

Archivált. A fejlesztés egy hét után (2021. január 22–28.) leállt. Csak a felhasználók beléptetési folyamata készült el. Az utolsó nyolc commit csak a `testfile.txt` fájlt módosítja.

## Mit tud

- Regisztráció, bejelentkezés, e-mail-megerősítés és profilkezelés a Laravel Jetstream (Livewire) és a Fortify segítségével.
- A `users` tábla kiegészült vezeték-, középső és keresztnévvel, vezetékes és mobil telefonszámmal, valamint egy `status` oszloppal (`2021_01_22_120813_add_required_columns_to_users_table.php` migráció).
- A vezérlőpult üdvözlőoldala három lépésben, képernyőképekkel (`public/img/`) vezeti végig az új felhasználót az azonosítási folyamaton.
- Amikor a felhasználó először kitölti a profilját, a státusza 2 lesz, a rendszer kilépteti, és egy üzenet jelzi, hogy a fiók adminisztrátori jóváhagyásra vár (`app/Actions/Fortify/UpdateUserProfileInformation.php`).

Ebben a változatban nincs adminisztrátori jóváhagyó felület, és nincs állat- vagy szállításkezelés. A felület angol és magyar nyelvű (a magyar 2026-ban került bele, lásd: [Nyelvek](#nyelvek)).

## Technológia

- PHP ^7.3 | ^8.0, Laravel 8.12
- Laravel Jetstream 2 (Livewire 2), Fortify, Sanctum, `mattlibera/livewire-flash`
- Tailwind CSS 2, Alpine.js 2, Laravel Mix 6
- MySQL (a `.env.example` szerint), adatbázisban tárolt munkamenetek

## Felépítés

Szabványos Laravel 8 váz. A projektre jellemző részek:

| Útvonal | Tartalom |
| :------ | :------- |
| `app/Actions/Fortify/` | Regisztráció és profilfrissítés logikája |
| `database/migrations/2021_01_22_*` | Munkamenet-tábla és a felhasználók új oszlopai |
| `resources/views/vendor/jetstream/components/welcome.blade.php` | A beléptetés lépései |
| `resources/views/auth/login.blade.php` | Üzenet az automatikus kiléptetés után |
| `config/livewire-flash.php` | Az üzenetek beállításai |
| `public/img/` | Útmutató képek |

## Futtatás (történeti)

2026. december 11-én kipróbálva, **PHP 8.0**-val (a rögzített függőségek PHP 8.1 vagy újabb verzión nem telepíthetők). Gyors helyi futtatáshoz SQLite is elég (`DB_CONNECTION=sqlite`); az eredeti beállítás MySQL-t használt.

```sh
composer install
npm install && npm run dev
cp .env.example .env      # a MySQL-kapcsolat beállítása
php artisan key:generate
php artisan migrate
php artisan serve
```

A tesztek memóriabeli SQLite-adatbázist használnak (`phpunit.xml`): `php artisan test` (39 teszt, 3 kihagyva).

## Nyelvek

A felület angolul (alapértelmezés) és magyarul érhető el. A magyar szövegek a `resources/lang/hu.json` és a `resources/lang/hu/*.php` fájlokban vannak (validáció, hitelesítés, jelszó-visszaállítás, lapozás), a felhasználási feltételek és az adatvédelmi irányelvek helykitöltő szövege pedig a `resources/markdown/*.hu.md` fájlokban.

- Az `.env` fájl `APP_LOCALE` értéke adja meg az alapértelmezett nyelvet (`en` vagy `hu`).
- Minden oldalon van `English · Magyar` nyelvváltó (jobb felül, illetve a felhasználói menüben). A `/locale/{en|hu}` címet hívja, amely a választást a munkamenetben tárolja; a `SetLocale` middleware minden kérésnél ezt alkalmazza.
- A nyelvváltást a `tests/Feature/LocaleTest.php` teszteli.

A korábbi, felhasználót létrehozó feature tesztek tiszta checkoutnál hibára futnak, mert a `UserFactory` még a `name` oszlopot tölti ki, amelyet az egyedi migráció lecserélt. Ez a nyelvi munkától független, ezért nem módosult.

## Licenc

Nincs LICENSE fájl. A `composer.json` `"license": "MIT"` mezője a Laravel-vázból származik, a projekt kódjára nem vonatkozik. Minden jog fenntartva.

## Szerző

Bozsik Armand Viktor
