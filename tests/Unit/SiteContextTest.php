<?php

namespace Tests\Unit;

use App\Support\SiteContext;
use Tests\TestCase;

class SiteContextTest extends TestCase
{
    public function test_staging_host_is_always_noindex(): void
    {
        config([
            'site.noindex' => false,
            'site.staging_hosts' => ['notame.pro', 'www.notame.pro'],
        ]);

        $this->assertTrue(SiteContext::isStagingHost('notame.pro'));
        $this->assertTrue(SiteContext::isStagingHost('www.notame.pro'));
        $this->assertFalse(SiteContext::isStagingHost('notame.ru'));
        $this->assertFalse(SiteContext::isStagingHost('gorod-magazine.ru'));
    }

    public function test_gorod_brand_defaults_are_closed_to_indexing(): void
    {
        $this->assertSame('notame', config('site.brand'));
        $this->assertFalse((bool) config('site.noindex'));
        $this->assertContains('notame.pro', config('site.staging_hosts'));
    }

    public function test_blank_site_names_keep_brand_defaults(): void
    {
        config([
            'site.brand' => 'notame',
            'site.name' => '',
            'site.name_ru' => '  ',
            'site.tagline' => '',
        ]);

        $this->assertSame('Нота Миру', SiteContext::name());
        $this->assertSame('Нота Миру', SiteContext::nameRu());
        $this->assertSame('Новости музыки, культуры и шоу-бизнеса', SiteContext::tagline());

        config([
            'site.brand' => 'gorod',
            'site.name' => '',
            'site.name_ru' => '',
            'site.tagline' => '',
        ]);

        $this->assertSame('GOROD MAGAZINE', SiteContext::name());
        $this->assertSame('Журнал Город', SiteContext::nameRu());
        $this->assertNotSame('', SiteContext::tagline());
    }
}
