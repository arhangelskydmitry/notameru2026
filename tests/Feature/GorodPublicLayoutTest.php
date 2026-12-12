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
        $response->assertSee('/category/moda-stile/', false);
        $response->assertSee('gorod-magazine.css', false);
        $response->assertDontSee('Нота Миру', false);
        $response->assertSee('noindex, nofollow', false);
        $response->assertSee('rel="canonical" href="https://notame.pro/"', false);
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }

    public function test_section_and_editorial_routes_exist_before_content_import(): void
    {
        $this->get('https://notame.pro/category/moda-stile/')
            ->assertOk()
            ->assertSee('мода и стиль', false)
            ->assertSee('rel="canonical" href="https://notame.pro/category/moda-stile/"', false);

        $this->get('https://notame.pro/category/svetskaya-hronika/interview/')
            ->assertOk()
            ->assertSee('Интервью', false);

        $this->get('https://notame.pro/redakciya/')
            ->assertOk()
            ->assertSee('О печатном журнале', false)
            ->assertSee('Смитт Кира', false)
            ->assertSee('gorod-split', false)
            ->assertSee('gorod-sidebar', false)
            ->assertSee('href="https://notame.pro/redakciya/"', false);

        $this->get('https://notame.pro/sitemap-html')
            ->assertOk()
            ->assertSee('href="https://notame.pro/category/moda-stile/"', false)
            ->assertSee('href="https://notame.pro/category/svetskaya-hronika/interview/"', false)
            ->assertDontSee('href="https://notame.pro/category/moda-stile"', false);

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

    public function test_archive_pager_stays_on_the_archive_url(): void
    {
        $html = view('frontend.gorod.category', [
            'title' => 'мода',
            'path' => 'moda',
            'pagerBase' => 'https://notame.pro/tag/moda/',
            'posts' => collect(),
            'page' => 1,
            'pages' => 2,
        ])->render();

        $this->assertStringContainsString('https://notame.pro/tag/moda/?page=2', $html);
        $this->assertStringNotContainsString('/category/moda/', $html);
    }

    public function test_gorod_archives_show_older_posts_on_later_pages(): void
    {
        $database = database_path('testing-gorod-archives.sqlite');
        @unlink($database);
        touch($database);

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $database,
            'database.connections.wordpress' => [
                'driver' => 'sqlite',
                'database' => $database,
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
        ]);
        \Illuminate\Support\Facades\DB::purge('sqlite');
        \Illuminate\Support\Facades\DB::purge('wordpress');

        $schema = \Illuminate\Support\Facades\Schema::connection('wordpress');
        $schema->create('wp_posts', function ($table) {
            $table->integer('ID');
            $table->integer('post_author')->default(1);
            $table->dateTime('post_date');
            $table->text('post_content')->nullable();
            $table->string('post_title');
            $table->text('post_excerpt')->nullable();
            $table->string('post_status');
            $table->string('post_name');
            $table->string('post_type');
        });
        $schema->create('wp_postmeta', function ($table) {
            $table->increments('meta_id');
            $table->integer('post_id');
            $table->string('meta_key')->nullable();
            $table->text('meta_value')->nullable();
        });
        $schema->create('wp_terms', function ($table) {
            $table->integer('term_id');
            $table->string('name');
            $table->string('slug');
        });
        $schema->create('wp_term_taxonomy', function ($table) {
            $table->integer('term_taxonomy_id');
            $table->integer('term_id');
            $table->string('taxonomy');
        });
        $schema->create('wp_term_relationships', function ($table) {
            $table->integer('object_id');
            $table->integer('term_taxonomy_id');
        });
        $schema->create('wp_users', function ($table) {
            $table->integer('ID');
            $table->string('display_name')->nullable();
            $table->string('user_nicename')->nullable();
        });
        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_users')->insert([
            'ID' => 7,
            'display_name' => 'Кира',
            'user_nicename' => 'kira',
        ]);

        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_terms')->insert([
            'term_id' => 1,
            'name' => 'Мода',
            'slug' => 'moda',
        ]);
        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_term_taxonomy')->insert([
            'term_taxonomy_id' => 1,
            'term_id' => 1,
            'taxonomy' => 'post_tag',
        ]);

        for ($i = 1; $i <= 21; $i++) {
            \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_posts')->insert([
                'ID' => $i,
                'post_author' => 7,
                'post_date' => sprintf('2024-05-%02d 10:00:00', min($i, 28)),
                'post_content' => 'Текст ' . $i,
                'post_title' => 'Материал ' . $i,
                'post_excerpt' => 'Анонс ' . $i,
                'post_status' => 'publish',
                'post_name' => 'material-' . $i,
                'post_type' => 'post',
            ]);
            \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_term_relationships')->insert([
                'object_id' => $i,
                'term_taxonomy_id' => 1,
            ]);
        }

        $this->assertSame(
            ['Материал 11', 'Материал 10', 'Материал 9', 'Материал 8', 'Материал 7', 'Материал 6', 'Материал 5', 'Материал 4', 'Материал 3', 'Материал 2'],
            \App\Support\GorodJournal::byTag('moda', 10, 2)->pluck('post_title')->all()
        );
        $this->assertSame(['Материал 1'], \App\Support\GorodJournal::inPeriod('2024', null, 20, 2)->pluck('post_title')->all());
        $this->assertSame(
            ['Материал 6', 'Материал 5', 'Материал 4', 'Материал 3', 'Материал 2', 'Материал 1'],
            \App\Support\GorodJournal::search('Материал', 15, 2)->pluck('post_title')->all()
        );

        $tied = [];
        for ($i = 201; $i <= 212; $i++) {
            $tied[] = [
                'ID' => $i,
                'post_author' => 9,
                'post_date' => '2024-07-01 10:00:00',
                'post_content' => 'Ничья ' . $i,
                'post_title' => 'Ничья ' . $i,
                'post_excerpt' => 'Ничья ' . $i,
                'post_status' => 'publish',
                'post_name' => 'tie-' . $i,
                'post_type' => 'post',
            ];
        }
        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_posts')->insert($tied);
        $pageOne = \App\Support\GorodJournal::byAuthor(9, 10, 1)->pluck('ID')->all();
        $pageTwo = \App\Support\GorodJournal::byAuthor(9, 10, 2)->pluck('ID')->all();
        $this->assertSame([212, 211, 210, 209, 208, 207, 206, 205, 204, 203], $pageOne);
        $this->assertSame([202, 201], $pageTwo);
        $this->assertSame([], array_values(array_intersect($pageOne, $pageTwo)));

        $this->get('https://notame.pro/tag/moda/?page=2')
            ->assertOk()
            ->assertSee('<title>Мода</title>', false)
            ->assertSee('rel="canonical" href="https://notame.pro/tag/moda/?page=2"', false)
            ->assertSee('Материал 2', false)
            ->assertSee('/tag/moda/?page=1', false)
            ->assertDontSee('/category/moda/', false);

        $this->get('https://notame.pro/author/7/?page=2')
            ->assertOk()
            ->assertSee('<title>Кира</title>', false)
            ->assertSee('Материал 2', false)
            ->assertSee('/author/7/?page=1', false);

        $this->get('https://notame.pro/author/999/')
            ->assertNotFound();

        $this->get('https://notame.pro/search?s=Материал&page=2')
            ->assertOk()
            ->assertSee('rel="canonical" href="https://notame.pro/search/?page=2&amp;s=', false);

        $quoted = $this->get('https://notame.pro/tag/%22%3E%3Csvg');
        $quoted->assertNotFound();
        preg_match('/rel="canonical" href="([^"]*)"/', $quoted->getContent(), $quotedCanonical);
        $this->assertNotSame('', $quotedCanonical[1] ?? '');
        $this->assertStringNotContainsString('"><', $quotedCanonical[1] ?? '');
        $this->assertStringNotContainsString('href="https://notame.pro/tag/">', $quoted->getContent());

        $this->get('https://notame.pro/archive/2024/?page=2')
            ->assertOk()
            ->assertSee('Материал 1', false)
            ->assertSee('/archive/2024/?page=1', false);

        $this->get('https://notame.pro/archive/2024/05/?page=2')
            ->assertOk()
            ->assertSee('Материал 1', false)
            ->assertSee('/archive/2024/05/?page=1', false);

        $this->get('https://notame.pro/search?s=Материал&page=2')
            ->assertOk()
            ->assertSee('Материал 1', false)
            ->assertSee('page=1', false);

        for ($i = 101; $i <= 121; $i++) {
            \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_posts')->insert([
                'ID' => $i,
                'post_author' => 8,
                'post_date' => '2024-06-15 10:00:00',
                'post_content' => 'День ' . $i,
                'post_title' => 'День ' . $i,
                'post_excerpt' => 'День ' . $i,
                'post_status' => 'publish',
                'post_name' => 'day-' . $i,
                'post_type' => 'post',
            ]);
        }

        $this->get('https://notame.pro/date/2024-06-15/?page=2')
            ->assertOk()
            ->assertSee('День 101', false)
            ->assertSee('/date/2024-06-15/?page=1', false);

        @unlink($database);
    }

    public function test_uncategorized_posts_link_to_the_slug_url(): void
    {
        $post = new \App\Models\WordPress\Post();
        $post->forceFill([
            'post_name' => 'bez-rubriki',
            'post_date' => now(),
        ]);
        $post->setRelation('categories', collect());

        $uncategorizedUrl = \App\Support\GorodJournal::postUrl($post);
        $this->assertStringEndsWith('/bez-rubriki/', $uncategorizedUrl);
        $this->assertStringNotContainsString('uncategorized', $uncategorizedUrl);

        $category = new \App\Models\WordPress\Term();
        $category->slug = 'moda-stile';
        $taxonomy = new \App\Models\WordPress\TermTaxonomy();
        $taxonomy->setRelation('term', $category);
        $post->setRelation('categories', collect([$taxonomy]));

        $this->assertStringEndsWith(
            '/moda-stile/' . now()->format('Y/m/d') . '/bez-rubriki/',
            \App\Support\GorodJournal::postUrl($post)
        );

        $later = new \App\Models\WordPress\Term();
        $later->slug = 'kultura';
        $laterTaxonomy = new \App\Models\WordPress\TermTaxonomy();
        $laterTaxonomy->term_id = 40;
        $laterTaxonomy->term_taxonomy_id = 40;
        $laterTaxonomy->setRelation('term', $later);

        $primary = new \App\Models\WordPress\Term();
        $primary->slug = 'svetskaya-hronika';
        $primaryTaxonomy = new \App\Models\WordPress\TermTaxonomy();
        $primaryTaxonomy->term_id = 12;
        $primaryTaxonomy->term_taxonomy_id = 12;
        $primaryTaxonomy->setRelation('term', $primary);

        $post->setRelation('categories', collect([$laterTaxonomy, $primaryTaxonomy]));
        $firstUrl = \App\Support\GorodJournal::postUrl($post);
        $post->setRelation('categories', collect([$primaryTaxonomy, $laterTaxonomy]));

        $this->assertSame($firstUrl, \App\Support\GorodJournal::postUrl($post));
        $this->assertStringEndsWith(
            '/svetskaya-hronika/' . now()->format('Y/m/d') . '/bez-rubriki/',
            $firstUrl
        );
        $this->assertStringEndsWith(
            '/category/moda-stile/',
            \App\Support\GorodJournal::canonicalUrl('http://localhost/category/moda-stile')
        );
    }

    public function test_dated_uncategorized_article_url_still_opens(): void
    {
        $database = database_path('testing-gorod-uncategorized.sqlite');
        @unlink($database);
        touch($database);

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $database,
            'database.connections.wordpress' => [
                'driver' => 'sqlite',
                'database' => $database,
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
        ]);
        \Illuminate\Support\Facades\DB::purge('sqlite');
        \Illuminate\Support\Facades\DB::purge('wordpress');

        $schema = \Illuminate\Support\Facades\Schema::connection('wordpress');
        $schema->create('wp_posts', function ($table) {
            $table->integer('ID');
            $table->integer('post_author')->default(1);
            $table->dateTime('post_date');
            $table->text('post_content')->nullable();
            $table->string('post_title');
            $table->text('post_excerpt')->nullable();
            $table->string('post_status');
            $table->string('post_name');
            $table->string('post_type');
        });
        $schema->create('wp_postmeta', function ($table) {
            $table->increments('meta_id');
            $table->integer('post_id');
            $table->string('meta_key')->nullable();
            $table->text('meta_value')->nullable();
        });
        $schema->create('wp_terms', function ($table) {
            $table->integer('term_id');
            $table->string('name');
            $table->string('slug');
        });
        $schema->create('wp_term_taxonomy', function ($table) {
            $table->integer('term_taxonomy_id');
            $table->integer('term_id');
            $table->string('taxonomy');
        });
        $schema->create('wp_term_relationships', function ($table) {
            $table->integer('object_id');
            $table->integer('term_taxonomy_id');
        });
        $schema->create('wp_users', function ($table) {
            $table->integer('ID');
            $table->string('display_name')->nullable();
            $table->string('user_nicename')->nullable();
        });

        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_users')->insert([
            'ID' => 1,
            'display_name' => 'Редакция',
            'user_nicename' => 'redakciya',
        ]);
        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_posts')->insert([
            'ID' => 41,
            'post_author' => 1,
            'post_date' => '2024-03-04 10:00:00',
            'post_content' => '<p>Текст без рубрики</p>',
            'post_title' => 'Материал без рубрики',
            'post_excerpt' => 'Анонс',
            'post_status' => 'publish',
            'post_name' => 'bez-rubriki',
            'post_type' => 'post',
        ]);

        $this->get('https://notame.pro/bez-rubriki/')
            ->assertOk()
            ->assertSee('Материал без рубрики', false)
            ->assertSee('rel="canonical" href="https://notame.pro/bez-rubriki/"', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');

        $feed = $this->get('https://notame.pro/feed');
        $feed->assertOk();
        $feed->assertSee('<link>', false);
        $feed->assertSee('/bez-rubriki/</link>', false);
        $feed->assertDontSee('<link>https://notame.pro/bez-rubriki</link>', false);

        $this->get('https://notame.pro/uncategorized/2024/03/04/bez-rubriki/')
            ->assertOk()
            ->assertSee('Материал без рубрики', false);

        @unlink($database);
    }

    public function test_notame_pro_keeps_trailing_slash_urls(): void
    {
        $htaccess = file_get_contents(public_path('.htaccess'));

        $this->assertStringNotContainsString('https://notame.pro%1', $htaccess);
        $this->assertStringContainsString('https://notame.ru%1', $htaccess);
        $this->assertStringContainsString('RewriteRule ^(robots\\.txt|sitemap\\.xml)$ index.php [L]', $htaccess);

        $this->get('https://notame.pro/category/moda-stile/')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');

        $request = \Illuminate\Http\Request::create('http://notame.pro/category/moda-stile/', 'GET');
        $response = (new \App\Http\Middleware\ForceHttps())->httpsRedirect($request);
        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('https://notame.pro/category/moda-stile/', $response->headers->get('Location'));
    }

    public function test_publish_failure_does_not_skip_max_auto_post_on_gorod_staging(): void
    {
        $this->withMiddleware(\App\Http\Middleware\PublishScheduledPosts::class);

        $publisher = \Mockery::mock(\App\Services\ScheduledPostPublisher::class);
        $publisher->shouldReceive('publishDuePosts')->once()->andThrow(new \RuntimeException('publish failed'));
        $max = \Mockery::mock(\App\Services\MaxAutoPoster::class);
        $max->shouldReceive('postLatestIfDue')->once();
        $this->app->instance(\App\Services\ScheduledPostPublisher::class, $publisher);
        $this->app->instance(\App\Services\MaxAutoPoster::class, $max);

        $this->get('https://notame.pro/')
            ->assertOk()
            ->assertSee('GOROD MAGAZINE', false);
    }

    public function test_publish_failure_still_surfaces_on_an_indexable_notame_host(): void
    {
        $this->withMiddleware(\App\Http\Middleware\PublishScheduledPosts::class);
        config([
            'site.brand' => 'notame',
            'site.noindex' => true,
        ]);

        $publisher = \Mockery::mock(\App\Services\ScheduledPostPublisher::class);
        $publisher->shouldReceive('publishDuePosts')->once()->andThrow(new \RuntimeException('publish failed'));
        $max = \Mockery::mock(\App\Services\MaxAutoPoster::class);
        $max->shouldReceive('postLatestIfDue')->never();
        $this->app->instance(\App\Services\ScheduledPostPublisher::class, $publisher);
        $this->app->instance(\App\Services\MaxAutoPoster::class, $max);

        $this->withoutExceptionHandling();
        $this->expectException(\RuntimeException::class);
        $this->get('http://localhost/');
    }

    public function test_gorod_reads_wordpress_taxonomy_when_databases_are_split(): void
    {
        $appDatabase = database_path('testing-gorod-app.sqlite');
        $wordpressDatabase = database_path('testing-gorod-wp.sqlite');
        @unlink($appDatabase);
        @unlink($wordpressDatabase);
        touch($appDatabase);
        touch($wordpressDatabase);

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => $appDatabase,
            'database.connections.wordpress' => [
                'driver' => 'sqlite',
                'database' => $wordpressDatabase,
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
        ]);
        \Illuminate\Support\Facades\DB::purge('sqlite');
        \Illuminate\Support\Facades\DB::purge('wordpress');

        \Illuminate\Support\Facades\Schema::connection('sqlite')->create('post_seo', function ($table) {
            $table->increments('id');
            $table->integer('post_id');
            $table->string('og_image')->nullable();
        });

        $schema = \Illuminate\Support\Facades\Schema::connection('wordpress');
        $schema->create('wp_posts', function ($table) {
            $table->integer('ID');
            $table->integer('post_author')->default(1);
            $table->dateTime('post_date');
            $table->text('post_content')->nullable();
            $table->string('post_title');
            $table->text('post_excerpt')->nullable();
            $table->string('post_status');
            $table->string('post_name');
            $table->string('post_type');
        });
        $schema->create('wp_postmeta', function ($table) {
            $table->increments('meta_id');
            $table->integer('post_id');
            $table->string('meta_key')->nullable();
            $table->text('meta_value')->nullable();
        });
        $schema->create('wp_terms', function ($table) {
            $table->integer('term_id');
            $table->string('name');
            $table->string('slug');
        });
        $schema->create('wp_term_taxonomy', function ($table) {
            $table->integer('term_taxonomy_id');
            $table->integer('term_id');
            $table->string('taxonomy');
        });
        $schema->create('wp_term_relationships', function ($table) {
            $table->integer('object_id');
            $table->integer('term_taxonomy_id');
        });
        $schema->create('wp_users', function ($table) {
            $table->integer('ID');
            $table->string('display_name')->nullable();
            $table->string('user_nicename')->nullable();
        });

        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_terms')->insert([
            ['term_id' => 1, 'name' => 'мода и стиль', 'slug' => 'moda-stile'],
            ['term_id' => 2, 'name' => 'кино', 'slug' => 'kino'],
        ]);
        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_term_taxonomy')->insert([
            ['term_taxonomy_id' => 1, 'term_id' => 1, 'taxonomy' => 'category'],
            ['term_taxonomy_id' => 2, 'term_id' => 2, 'taxonomy' => 'post_tag'],
        ]);
        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_posts')->insert([
            'ID' => 11,
            'post_author' => 99,
            'post_date' => now()->subDay()->format('Y-m-d H:i:s'),
            'post_content' => 'Текст',
            'post_title' => 'Показ без автора',
            'post_excerpt' => 'Анонс',
            'post_status' => 'publish',
            'post_name' => 'pokaz-bez-avtora',
            'post_type' => 'post',
        ]);
        \Illuminate\Support\Facades\DB::connection('wordpress')->table('wp_term_relationships')->insert([
            ['object_id' => 11, 'term_taxonomy_id' => 1],
            ['object_id' => 11, 'term_taxonomy_id' => 2],
        ]);

        $this->get('https://notame.pro/category/moda-stile/')
            ->assertOk()
            ->assertSee('Показ без автора', false);

        $this->get('https://notame.pro/tag/kino/')
            ->assertOk()
            ->assertSee('<title>кино</title>', false)
            ->assertSee('Показ без автора', false);

        $rambler = $this->get('https://notame.pro/feed/rambler');
        $rambler->assertOk();
        $rambler->assertSee('<author>Редакция</author>', false);
        $rambler->assertDontSee('Редакция Нота Миру', false);

        $yandex = $this->get('https://notame.pro/yandex/news');
        $yandex->assertOk();
        $yandex->assertSee('<author>Редакция</author>', false);
        $yandex->assertDontSee('Редакция Нота Миру', false);

        @unlink($appDatabase);
        @unlink($wordpressDatabase);
    }
}
