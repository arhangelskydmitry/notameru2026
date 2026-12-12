<?php

namespace Tests\Feature;

use Tests\TestCase;

class GorodPublicLayoutTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\App\Http\Middleware\PublishScheduledPosts::class);
        config([
            'site.brand' => 'gorod',
            'site.name' => 'GOROD MAGAZINE',
            'site.noindex' => true,
            'site.staging_hosts' => ['notame.pro', 'www.notame.pro'],
            'app.url' => 'https://notame.pro',
        ]);
    }

    public function test_homepage_uses_gorod_structure_and_stays_noindex(): void
    {
        $response = $this->get('https://notame.pro/');

        $response->assertOk();
        $response->assertSee('GOROD MAGAZINE', false);
        $response->assertSee('Светская хроника', false);
        $response->assertSee('НОВОСТИ ШОУ-БИЗНЕСА', false);
        $response->assertSee('ПРЕМЬЕРЫ И РЕЛИЗЫ', false);
        $response->assertSee('Рекомендуем', false);
        $response->assertSee('gorod-magazine.css', false);
        $response->assertDontSee('Нота Миру', false);
        $response->assertSee('noindex, nofollow', false);
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }

    public function test_section_and_editorial_routes_exist_before_content_import(): void
    {
        $this->get('https://notame.pro/category/moda-stile/')
            ->assertOk()
            ->assertSee('мода и стиль', false);

        $this->get('https://notame.pro/category/svetskaya-hronika/interview/')
            ->assertOk()
            ->assertSee('Интервью', false);

        $this->get('https://notame.pro/redakciya/')
            ->assertOk()
            ->assertSee('О печатном журнале', false)
            ->assertSee('Смитт Кира', false)
            ->assertSee('gorod-split', false)
            ->assertSee('gorod-sidebar', false);

        $feed = $this->get('https://notame.pro/feed');
        $feed->assertOk();
        $feed->assertSee('<link>https://notame.pro</link>', false);
        $feed->assertDontSee('https://notame.ru</link>', false);
        $feed->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }

    public function test_gorod_staging_keeps_notame_admin_and_neural_routes(): void
    {
        $this->get('https://notame.pro/notaadmin/login')
            ->assertOk()
            ->assertSee('GOROD MAGAZINE', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');

        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.seo-settings'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.posts.generate-seo'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.posts.rewrite-content'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.seo-analysis'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.posts'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.pages'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.categories'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.tags.index'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.menu'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.banners'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.users'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.seo-settings.test-provider'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.press-cards.index'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.backups.index'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('admin.yandex'));
        $this->assertTrue(\Illuminate\Support\Facades\Route::has('wallboard'));

        $this->get('https://notame.pro/notaadmin/seo-settings')
            ->assertRedirect(route('admin.login'));

        $this->assertArrayHasKey('openai', config('services'));
        $this->assertArrayHasKey('gigachat', config('services'));
        $this->assertArrayHasKey('chatinfo', config('services'));
        $this->assertArrayHasKey('notame_agent', config('services'));
        $this->assertArrayHasKey('telegram', config('services'));
        $this->assertArrayHasKey('vk', config('services'));
        $this->assertTrue(array_key_exists('api_key', config('services.openai')));
        $this->assertTrue(array_key_exists('api_key', config('services.chatinfo')));
        $this->assertTrue(array_key_exists('client_id', config('services.gigachat')));
        $this->assertTrue(array_key_exists('internal_token', config('services.notame_agent')));

        $uris = collect(\Illuminate\Support\Facades\Route::getRoutes())->map->uri();
        $this->assertTrue($uris->contains('api/mac/v1/assistant/chat'));
        $this->assertTrue($uris->contains('api/mac/v1/posts/seo/generate'));
        $this->assertTrue($uris->contains('api/mac/v1/posts/summarize'));
    }
}
