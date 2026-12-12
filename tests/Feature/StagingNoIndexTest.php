<?php

namespace Tests\Feature;

use Tests\TestCase;

class StagingNoIndexTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\PublishScheduledPosts::class);
    }

    public function test_default_host_robots_txt_stays_indexable_for_notame(): void
    {
        config([
            'site.brand' => 'notame',
            'site.noindex' => false,
            'site.staging_hosts' => ['notame.pro', 'www.notame.pro'],
        ]);

        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertSee('Allow: /', false);
        $response->assertSee('Sitemap:', false);
        $response->assertHeaderMissing('X-Robots-Tag');
    }

    public function test_notame_pro_is_hard_noindex(): void
    {
        config([
            'site.brand' => 'gorod',
            'site.name' => 'GOROD MAGAZINE',
            'site.noindex' => false,
            'site.staging_hosts' => ['notame.pro', 'www.notame.pro'],
            'site.robots' => 'noindex, nofollow, noarchive, nosnippet',
        ]);

        $robots = $this->get('https://notame.pro/robots.txt');
        $robots->assertOk();
        $robots->assertSee("User-agent: *\nDisallow: /", false);
        $robots->assertDontSee('Sitemap:', false);
        $robots->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');

        $login = $this->get('https://notame.pro/notaadmin/login');
        $login->assertOk();
        $login->assertSee('noindex, nofollow, noarchive, nosnippet', false);
        $login->assertSee('GOROD MAGAZINE', false);
        $login->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');

        $sitemap = $this->get('https://notame.pro/sitemap.xml');
        $sitemap->assertNotFound();
        $sitemap->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');

        $htaccess = file_get_contents(public_path('.htaccess'));
        $this->assertIsString($htaccess);
        $this->assertStringContainsString('RewriteRule ^(robots\\.txt|sitemap\\.xml)$ index.php [L]', $htaccess);
        $this->assertStringNotContainsString('https://notame.pro%1', $htaccess);
        $this->assertStringContainsString('https://notame.ru%1', $htaccess);
    }

    public function test_site_noindex_flag_closes_any_host(): void
    {
        config([
            'site.noindex' => true,
            'site.staging_hosts' => ['notame.pro'],
        ]);

        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertSee('Disallow: /', false);
        $response->assertDontSee('Sitemap:', false);
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }
}
