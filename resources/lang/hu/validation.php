<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines (Hungarian)
    |--------------------------------------------------------------------------
    */

    'accepted' => 'A(z) :attribute mezőt el kell fogadni.',
    'active_url' => 'A(z) :attribute nem érvényes URL.',
    'after' => 'A(z) :attribute mezőnek :date utáni dátumnak kell lennie.',
    'after_or_equal' => 'A(z) :attribute mezőnek :date napján vagy utána kell lennie.',
    'alpha' => 'A(z) :attribute csak betűket tartalmazhat.',
    'alpha_dash' => 'A(z) :attribute csak betűket, számokat, kötőjelet és aláhúzásjelet tartalmazhat.',
    'alpha_num' => 'A(z) :attribute csak betűket és számokat tartalmazhat.',
    'array' => 'A(z) :attribute mezőnek tömbnek kell lennie.',
    'before' => 'A(z) :attribute mezőnek :date előtti dátumnak kell lennie.',
    'before_or_equal' => 'A(z) :attribute mezőnek :date napján vagy előtte kell lennie.',
    'between' => [
        'numeric' => 'A(z) :attribute értékének :min és :max között kell lennie.',
        'file' => 'A(z) :attribute méretének :min és :max kilobájt között kell lennie.',
        'string' => 'A(z) :attribute hosszának :min és :max karakter között kell lennie.',
        'array' => 'A(z) :attribute mezőnek :min és :max közötti elemet kell tartalmaznia.',
    ],
    'boolean' => 'A(z) :attribute mező értéke csak igaz vagy hamis lehet.',
    'confirmed' => 'A(z) :attribute megerősítése nem egyezik.',
    'date' => 'A(z) :attribute nem érvényes dátum.',
    'date_equals' => 'A(z) :attribute mezőnek :date dátummal kell megegyeznie.',
    'date_format' => 'A(z) :attribute nem felel meg a következő formátumnak: :format.',
    'different' => 'A(z) :attribute és a(z) :other mező értékének különböznie kell.',
    'digits' => 'A(z) :attribute mezőnek :digits számjegyből kell állnia.',
    'digits_between' => 'A(z) :attribute mezőnek :min és :max közötti számjegyből kell állnia.',
    'dimensions' => 'A(z) :attribute képméretei érvénytelenek.',
    'distinct' => 'A(z) :attribute mezőben ismétlődő érték van.',
    'email' => 'A(z) :attribute mezőnek érvényes e-mail-címnek kell lennie.',
    'ends_with' => 'A(z) :attribute mezőnek a következők egyikével kell végződnie: :values.',
    'exists' => 'A kiválasztott :attribute érvénytelen.',
    'file' => 'A(z) :attribute mezőnek fájlnak kell lennie.',
    'filled' => 'A(z) :attribute mező nem lehet üres.',
    'gt' => [
        'numeric' => 'A(z) :attribute értékének nagyobbnak kell lennie, mint :value.',
        'file' => 'A(z) :attribute méretének nagyobbnak kell lennie, mint :value kilobájt.',
        'string' => 'A(z) :attribute hosszának több mint :value karakternek kell lennie.',
        'array' => 'A(z) :attribute mezőnek több mint :value elemet kell tartalmaznia.',
    ],
    'gte' => [
        'numeric' => 'A(z) :attribute értékének legalább :value kell lennie.',
        'file' => 'A(z) :attribute méretének legalább :value kilobájtnak kell lennie.',
        'string' => 'A(z) :attribute hosszának legalább :value karakternek kell lennie.',
        'array' => 'A(z) :attribute mezőnek legalább :value elemet kell tartalmaznia.',
    ],
    'image' => 'A(z) :attribute mezőnek képnek kell lennie.',
    'in' => 'A kiválasztott :attribute érvénytelen.',
    'in_array' => 'A(z) :attribute értéke nem szerepel a következőben: :other.',
    'integer' => 'A(z) :attribute mezőnek egész számnak kell lennie.',
    'ip' => 'A(z) :attribute mezőnek érvényes IP-címnek kell lennie.',
    'ipv4' => 'A(z) :attribute mezőnek érvényes IPv4-címnek kell lennie.',
    'ipv6' => 'A(z) :attribute mezőnek érvényes IPv6-címnek kell lennie.',
    'json' => 'A(z) :attribute mezőnek érvényes JSON-szövegnek kell lennie.',
    'lt' => [
        'numeric' => 'A(z) :attribute értékének kisebbnek kell lennie, mint :value.',
        'file' => 'A(z) :attribute méretének kisebbnek kell lennie, mint :value kilobájt.',
        'string' => 'A(z) :attribute hosszának kevesebb mint :value karakternek kell lennie.',
        'array' => 'A(z) :attribute mezőnek kevesebb mint :value elemet kell tartalmaznia.',
    ],
    'lte' => [
        'numeric' => 'A(z) :attribute értéke legfeljebb :value lehet.',
        'file' => 'A(z) :attribute mérete legfeljebb :value kilobájt lehet.',
        'string' => 'A(z) :attribute hossza legfeljebb :value karakter lehet.',
        'array' => 'A(z) :attribute legfeljebb :value elemet tartalmazhat.',
    ],
    'max' => [
        'numeric' => 'A(z) :attribute értéke nem lehet nagyobb, mint :max.',
        'file' => 'A(z) :attribute mérete nem lehet nagyobb :max kilobájtnál.',
        'string' => 'A(z) :attribute hossza nem lehet több :max karakternél.',
        'array' => 'A(z) :attribute legfeljebb :max elemet tartalmazhat.',
    ],
    'mimes' => 'A(z) :attribute mezőnek a következő típusú fájlnak kell lennie: :values.',
    'mimetypes' => 'A(z) :attribute mezőnek a következő típusú fájlnak kell lennie: :values.',
    'min' => [
        'numeric' => 'A(z) :attribute értékének legalább :min kell lennie.',
        'file' => 'A(z) :attribute méretének legalább :min kilobájtnak kell lennie.',
        'string' => 'A(z) :attribute hosszának legalább :min karakternek kell lennie.',
        'array' => 'A(z) :attribute mezőnek legalább :min elemet kell tartalmaznia.',
    ],
    'multiple_of' => 'A(z) :attribute értékének :value többszörösének kell lennie.',
    'not_in' => 'A kiválasztott :attribute érvénytelen.',
    'not_regex' => 'A(z) :attribute formátuma érvénytelen.',
    'numeric' => 'A(z) :attribute mezőnek számnak kell lennie.',
    'password' => 'A jelszó helytelen.',
    'present' => 'A(z) :attribute mezőnek jelen kell lennie.',
    'regex' => 'A(z) :attribute formátuma érvénytelen.',
    'required' => 'A(z) :attribute mező kitöltése kötelező.',
    'required_if' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :other értéke :value.',
    'required_unless' => 'A(z) :attribute mező kitöltése kötelező, kivéve ha a(z) :other értéke a következők egyike: :values.',
    'required_with' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :values meg van adva.',
    'required_with_all' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :values meg vannak adva.',
    'required_without' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :values nincs megadva.',
    'required_without_all' => 'A(z) :attribute mező kitöltése kötelező, ha a(z) :values közül egyik sincs megadva.',
    'same' => 'A(z) :attribute és a(z) :other mezőnek egyeznie kell.',
    'size' => [
        'numeric' => 'A(z) :attribute értékének :size kell lennie.',
        'file' => 'A(z) :attribute méretének :size kilobájtnak kell lennie.',
        'string' => 'A(z) :attribute hosszának :size karakternek kell lennie.',
        'array' => 'A(z) :attribute mezőnek :size elemet kell tartalmaznia.',
    ],
    'starts_with' => 'A(z) :attribute mezőnek a következők egyikével kell kezdődnie: :values.',
    'string' => 'A(z) :attribute mezőnek szövegnek kell lennie.',
    'timezone' => 'A(z) :attribute mezőnek érvényes időzónának kell lennie.',
    'unique' => 'A(z) :attribute már foglalt.',
    'uploaded' => 'A(z) :attribute feltöltése nem sikerült.',
    'url' => 'A(z) :attribute formátuma érvénytelen.',
    'uuid' => 'A(z) :attribute mezőnek érvényes UUID-nak kell lennie.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | Hungarian names for the form fields used in this application.
    |
    */

    'attributes' => [
        'username' => 'felhasználónév',
        'email' => 'e-mail-cím',
        'password' => 'jelszó',
        'current_password' => 'jelenlegi jelszó',
        'password_confirmation' => 'jelszó megerősítése',
        'firstname' => 'keresztnév',
        'middlename' => 'középső név',
        'lastname' => 'vezetéknév',
        'landlinetel' => 'vezetékes telefonszám',
        'mobiletel' => 'mobiltelefonszám',
        'photo' => 'fénykép',
        'terms' => 'felhasználási feltételek',
        'code' => 'kód',
        'recovery_code' => 'helyreállító kód',
        'name' => 'név',
    ],

];
