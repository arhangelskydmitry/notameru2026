<?php

$brand = strtolower(trim((string) env('SITE_BRAND', 'notame')));
if ($brand === '') {
    $brand = 'notame';
}

$gorod = $brand === 'gorod';

$envString = static function (string $key, string $default): string {
    $value = env($key);
    if (! is_string($value) || trim($value) === '') {
        return $default;
    }

    return $value;
};

return [

    /*
    |--------------------------------------------------------------------------
    | Public brand
    |--------------------------------------------------------------------------
    |
    | notame keeps the existing Notame public identity.
    | gorod switches labels and staging defaults for Gorod Magazine.
    | Public layout, sections, and article design stay on the journal look;
    | this flag only selects identity strings and indexing policy.
    |
    */

    'brand' => $brand,

    'name' => $envString('SITE_NAME', $gorod ? 'GOROD MAGAZINE' : 'Нота Миру'),

    'name_ru' => $envString('SITE_NAME_RU', $gorod ? 'Журнал Город' : 'Нота Миру'),

    'tagline' => $envString(
        'SITE_TAGLINE',
        $gorod
            ? 'Федеральный интернет-журнал: культура, мода, красота и жизнь города'
            : 'Новости музыки, культуры и шоу-бизнеса'
    ),

    /*
    |--------------------------------------------------------------------------
    | Staging hosts
    |--------------------------------------------------------------------------
    |
    | These hosts stay closed to search indexing until a later, explicit
    | unlock after Kira approves the full Gorod staging on notame.pro.
    | A request Host match always noindexes, even if SITE_NOINDEX is false.
    |
    */

    'staging_hosts' => array_values(array_filter(array_map(
        static fn (string $host): string => strtolower(trim($host)),
        explode(',', (string) env('SITE_STAGING_HOSTS', 'notame.pro,www.notame.pro'))
    ))),

    /*
    |--------------------------------------------------------------------------
    | Search indexing
    |--------------------------------------------------------------------------
    |
    | SITE_NOINDEX=true closes the whole app. Gorod brand defaults to closed
    | so a missing flag cannot open staging or a pre-cutover host.
    | notame.ru production stays indexable unless this flag is set.
    |
    */

    'noindex' => filter_var(
        env('SITE_NOINDEX', $gorod ? 'true' : 'false'),
        FILTER_VALIDATE_BOOLEAN
    ),

    'robots' => 'noindex, nofollow, noarchive, nosnippet',

];
