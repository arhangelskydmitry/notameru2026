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

    public function test_unknown_nested_sections_are_not_found(): void
    {
        $this->get('https://notame.pro/category/svetskaya-hronika/nope/')
            ->assertNotFound();
        $this->get('https://notame.pro/category/interier/interview/')
            ->assertNotFound();
        $this->get('https://notame.pro/category/moda-stile/trend/')
            ->assertOk()
            ->assertSee('Тренды', false);
    }

    public function test_search_title_escapes_the_query(): void
    {
        $payload = '"><script>alert(1)</script>';

        $this->get('https://notame.pro/search?q=' . urlencode($payload))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('&amp;quot;', false)
            ->assertSee('&quot;&gt;&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_article_markup_is_purified_and_title_is_escaped(): void
    {
        $post = new \App\Models\WordPress\Post();
        $post->forceFill([
            'post_title' => 'Safe <script>alert(1)</script>',
            'post_content' => '<p>Текст</p><script>alert(1)</script><img src="/uploads/photo.jpg" onerror="alert(1)">',
            'post_date' => now(),
        ]);
        $post->setRelation('categories', collect());
        $post->setRelation('tags', collect());

        $html = view('frontend.gorod.post', ['post' => $post])->render();

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringNotContainsString('onerror', $html);
        $this->assertStringContainsString('Safe &lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringContainsString('Текст', $html);
    }

    public function test_gorod_pages_can_be_indexed_only_when_staging_noindex_is_off(): void
    {
        config([
            'site.noindex' => false,
            'app.url' => 'http://localhost',
        ]);

        $this->get('http://localhost/')
            ->assertOk()
            ->assertSee('name="robots" content="index, follow"', false);

        config(['site.noindex' => true]);

        $this->get('http://localhost/')
            ->assertOk()
            ->assertSee('noindex, nofollow', false);
    }

    public function test_notame_homepage_metadata_and_nested_category_stay_unchanged(): void
    {
        $homepage = file_get_contents(resource_path('views/frontend/index.blade.php'));
        $this->assertStringContainsString('Нота Миру - Новости звезд шоу-бизнеса, музыки и культуры', $homepage);
        $this->assertStringContainsString('Последние новости музыки, шоу-бизнеса и культуры.', $homepage);

        config([
            'site.brand' => 'notame',
            'site.noindex' => false,
        ]);

        $this->withoutExceptionHandling();
        $this->expectException(\Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class);
        $this->get('/category/music/rock/');
    }
}
