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
}
