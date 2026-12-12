<?php

return [
    'social' => [
        ['label' => 'VK', 'url' => 'https://vk.com/gorod_megazine', 'icon' => 'vk'],
        ['label' => 'Instagram', 'url' => 'https://www.instagram.com/gorod_magazine.ru/', 'icon' => 'instagram'],
        ['label' => 'Twitter', 'url' => 'https://twitter.com/gorod_magazine', 'icon' => 'twitter'],
        ['label' => 'Facebook', 'url' => 'https://www.facebook.com/gorodmagazine.ru', 'icon' => 'facebook'],
    ],

    'menu' => [
        ['label' => 'Главная', 'url' => '/'],
        [
            'label' => 'Светская хроника',
            'url' => '/category/svetskaya-hronika/',
            'children' => [
                ['label' => 'Звездные новости', 'url' => '/category/svetskaya-hronika/'],
                ['label' => 'Интервью', 'url' => '/category/svetskaya-hronika/interview/'],
                ['label' => 'Персоны', 'url' => '/category/svetskaya-hronika/personi/'],
            ],
        ],
        [
            'label' => 'Красота и здоровье',
            'url' => '/category/krasota-i-zdorovie/',
            'children' => [
                ['label' => 'Уход за лицом', 'url' => '/category/krasota-i-zdorovie/face/'],
                ['label' => 'Уход за телом', 'url' => '/category/krasota-i-zdorovie/telo/'],
            ],
        ],
        [
            'label' => 'Мода и стиль',
            'url' => '/category/moda-stile/',
            'children' => [
                ['label' => 'Тренды', 'url' => '/category/moda-stile/trend/'],
            ],
        ],
        [
            'label' => 'Пульс города',
            'url' => '/category/puls-goroda/',
            'children' => [
                ['label' => 'Ночной город', 'url' => '/category/puls-goroda/noshnoi_gotod/'],
                ['label' => 'Новости', 'url' => '/category/puls-goroda/'],
            ],
        ],
        ['label' => 'GOROD рекомендует', 'url' => '/category/redakciya-sovet/'],
        ['label' => 'Секс и психология', 'url' => '/category/sex-i-psixologiya/'],
        ['label' => 'Премьеры и афиши', 'url' => '/category/kultura/'],
        ['label' => 'Эксклюзив', 'url' => '/category/ekskluzivnie-intervu-znamenitosti/'],
        ['label' => 'Редакция', 'url' => '/redakciya/'],
        ['label' => 'Интерьер', 'url' => '/category/interier/'],
    ],

    'sections' => [
        'svetskaya-hronika' => 'звезды',
        'interview' => 'Интервью',
        'personi' => 'персоны',
        'krasota-i-zdorovie' => 'красота и здоровье',
        'face' => 'лицо',
        'telo' => 'тело',
        'moda-stile' => 'мода и стиль',
        'trend' => 'тренды',
        'puls-goroda' => 'пульс города',
        'noshnoi_gotod' => 'НОЧНОЙ ГОРОД',
        'redakciya-sovet' => 'GOROD рекомендует',
        'sex-i-psixologiya' => 'секс и психология',
        'kultura' => 'Премьеры',
        'ekskluzivnie-intervu-znamenitosti' => 'эксклюзив',
        'interier' => 'интерьер',
    ],

    'homepage_blocks' => [
        ['title' => 'НОВОСТИ ШОУ-БИЗНЕСА', 'slug' => 'svetskaya-hronika'],
        ['title' => 'ПРЕМЬЕРЫ И РЕЛИЗЫ', 'slug' => 'kultura'],
        ['title' => 'ЭКСКЛЮЗИВНЫЕ ИНТЕРВЬЮ', 'slug' => 'ekskluzivnie-intervu-znamenitosti'],
        ['title' => 'BEAUTY — Настоящий женский журнал', 'slug' => 'krasota-i-zdorovie'],
        ['title' => 'СЕКС И ПСИХОЛОГИЯ', 'slug' => 'sex-i-psixologiya'],
        ['title' => 'ПУЛЬС ГОРОДА', 'slug' => 'puls-goroda'],
        ['title' => 'МОДА И СТИЛЬ', 'slug' => 'moda-stile'],
    ],

    'footer_note' => 'Интернет-издание «Журнал Город». Все права защищены. Перепечатка материалов данного сайта возможна только с письменного разрешения редакции. При цитировании ссылка на www.gorod-magazine.ru обязательна. 16+.',
];
