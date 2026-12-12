<?php

namespace App\Support;

use App\Models\WordPress\Post;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Throwable;

class GorodJournal
{
    public static function menu(): array
    {
        return (array) config('gorod.menu', []);
    }

    public static function menuUrl(string $path): string
    {
        $path = '/' . trim($path, '/');
        if ($path === '/') {
            return url('/');
        }

        return rtrim(url($path), '/') . '/';
    }

    public static function sectionTitle(string $slug): string
    {
        return (string) (config('gorod.sections.' . $slug) ?: $slug);
    }

    public static function sectionKnown(string $slug): bool
    {
        return array_key_exists($slug, (array) config('gorod.sections', []));
    }

    public static function nestedSectionKnown(string $parent, string $child): bool
    {
        foreach (self::menu() as $item) {
            $parentPath = trim((string) ($item['url'] ?? ''), '/');
            if ($parentPath !== 'category/' . $parent) {
                continue;
            }

            foreach ($item['children'] ?? [] as $menuChild) {
                if (trim((string) ($menuChild['url'] ?? ''), '/') === 'category/' . $parent . '/' . $child) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function postUrl(Post $post): string
    {
        $category = optional($post->categories)
            ->sortBy(fn ($taxonomy) => [
                (int) ($taxonomy->term_id ?: PHP_INT_MAX),
                (int) ($taxonomy->term_taxonomy_id ?: PHP_INT_MAX),
            ])
            ->first();
        $slug = trim((string) (optional(optional($category)->term)->slug ?? ''));
        $date = $post->post_date;

        if ($slug === '' || ! $date) {
            return self::menuUrl('/' . $post->post_name);
        }

        return self::menuUrl(sprintf(
            '/%s/%s/%s/%s/%s/',
            $slug,
            $date->format('Y'),
            $date->format('m'),
            $date->format('d'),
            $post->post_name
        ));
    }

    public static function canonicalUrl(?string $url = null): string
    {
        $explicit = $url !== null;
        $url = $url ?: url()->current();
        $parts = parse_url($url);
        $path = (string) ($parts['path'] ?? '/');
        $query = $explicit
            ? (string) ($parts['query'] ?? '')
            : (string) (request()->getQueryString() ?? '');

        $base = '';
        if (! empty($parts['scheme']) && ! empty($parts['host'])) {
            $base = $parts['scheme'] . '://' . $parts['host'];
            if (! empty($parts['port'])) {
                $base .= ':' . $parts['port'];
            }
        }

        if ($path === '' || $path === '/') {
            $canonical = ($base !== '' ? $base : rtrim((string) preg_replace('/\?.*/', '', $url), '/')) . '/';
        } else {
            $canonical = $base . rtrim($path, '/') . '/';
        }

        if ($query !== '') {
            $canonical .= '?' . $query;
        }

        return $canonical;
    }

    public static function imageUrl(?Post $post): ?string
    {
        if (! $post) {
            return null;
        }

        try {
            $image = $post->featured_image;
        } catch (Throwable) {
            return null;
        }

        if (! is_string($image) || $image === '') {
            return null;
        }

        $path = parse_url($image, PHP_URL_PATH) ?: $image;
        if (str_contains($path, '/wp-content/uploads/')) {
            $relative = Str::after($path, '/wp-content/uploads/');
            $local = public_path('uploads/' . $relative);
            if (is_file($local)) {
                return asset('uploads/' . $relative);
            }
            $imgnews = public_path('imgnews/' . $relative);
            if (is_file($imgnews)) {
                return asset('imgnews/' . $relative);
            }
        }

        return $image;
    }

    public static function excerpt(Post $post, int $limit = 180): string
    {
        $raw = trim(strip_tags((string) ($post->post_excerpt ?: $post->post_content)));

        return Str::limit(preg_replace('/\s+/u', ' ', $raw) ?: '', $limit);
    }

    public static function views(Post $post): int
    {
        try {
            return (int) $post->getMeta('post_views_count', 0);
        } catch (Throwable) {
            return 0;
        }
    }

    public static function formatViews(int $views): string
    {
        return number_format($views, 0, ',', ',');
    }

    public static function dateLabel($date): string
    {
        if (! $date) {
            return '';
        }

        $months = [
            1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля',
            5 => 'мая', 6 => 'июня', 7 => 'июля', 8 => 'августа',
            9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
        ];

        return ltrim($date->format('d'), '0') . ' ' . ($months[(int) $date->format('n')] ?? '') . ', ' . $date->format('Y');
    }

    public static function categoryNames(Post $post): string
    {
        try {
            return $post->categories
                ->map(fn ($taxonomy) => optional($taxonomy->term)->name)
                ->filter()
                ->implode(', ');
        } catch (Throwable) {
            return '';
        }
    }

    public static function latest(int $limit = 10): Collection
    {
        return self::query(fn () => Post::publiclyVisible()
            ->with(['categories.term', 'tags.term', 'meta'])
            ->orderBy('post_date', 'desc')
            ->orderBy('ID', 'desc')
            ->limit($limit)
            ->get());
    }

    public static function byCategory(string $slug, int $limit = 10, int $page = 1): Collection
    {
        return self::query(function () use ($slug, $limit, $page) {
            return Post::publiclyVisible()
                ->whereHas('categories.term', fn ($q) => $q->where('slug', $slug))
                ->with(['categories.term', 'tags.term', 'meta'])
                ->orderBy('post_date', 'desc')
                ->orderBy('ID', 'desc')
                ->skip(max(0, ($page - 1) * $limit))
                ->limit($limit)
                ->get();
        });
    }

    public static function categoryCount(string $slug): int
    {
        try {
            return Post::publiclyVisible()
                ->whereHas('categories.term', fn ($q) => $q->where('slug', $slug))
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    public static function byTag(string $slug, int $limit = 10, int $page = 1): Collection
    {
        return self::query(fn () => Post::publiclyVisible()
            ->whereHas('tags.term', fn ($q) => $q->where('slug', $slug))
            ->with(['categories.term', 'tags.term', 'meta'])
            ->orderBy('post_date', 'desc')
            ->orderBy('ID', 'desc')
            ->skip(max(0, ($page - 1) * $limit))
            ->limit($limit)
            ->get());
    }

    public static function tagCount(string $slug): int
    {
        try {
            return Post::publiclyVisible()
                ->whereHas('tags.term', fn ($q) => $q->where('slug', $slug))
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    public static function byAuthor($id, int $limit = 10, int $page = 1): Collection
    {
        return self::query(fn () => Post::publiclyVisible()
            ->where('post_author', $id)
            ->with(['categories.term', 'tags.term', 'meta'])
            ->orderBy('post_date', 'desc')
            ->orderBy('ID', 'desc')
            ->skip(max(0, ($page - 1) * $limit))
            ->limit($limit)
            ->get());
    }

    public static function authorCount($id): int
    {
        try {
            return Post::publiclyVisible()->where('post_author', $id)->count();
        } catch (Throwable) {
            return 0;
        }
    }

    public static function onDate(string $date, int $limit = 20, int $page = 1): Collection
    {
        return self::query(fn () => Post::publiclyVisible()
            ->whereDate('post_date', $date)
            ->with(['categories.term', 'tags.term', 'meta'])
            ->orderBy('post_date', 'desc')
            ->orderBy('ID', 'desc')
            ->skip(max(0, ($page - 1) * $limit))
            ->limit($limit)
            ->get());
    }

    public static function dateCount(string $date): int
    {
        try {
            return Post::publiclyVisible()->whereDate('post_date', $date)->count();
        } catch (Throwable) {
            return 0;
        }
    }

    public static function inPeriod(?string $year = null, ?string $month = null, int $limit = 20, int $page = 1): Collection
    {
        return self::query(function () use ($year, $month, $limit, $page) {
            $query = self::periodQuery($year, $month);

            return $query->skip(max(0, ($page - 1) * $limit))->limit($limit)->get();
        });
    }

    public static function periodCount(?string $year = null, ?string $month = null): int
    {
        try {
            return self::periodQuery($year, $month)->count();
        } catch (Throwable) {
            return 0;
        }
    }

    public static function search(string $query, int $limit = 15, int $page = 1): Collection
    {
        if ($query === '') {
            return collect();
        }

        return self::query(fn () => self::searchQuery($query)
            ->with(['categories.term', 'tags.term', 'meta'])
            ->orderBy('post_date', 'desc')
            ->orderBy('ID', 'desc')
            ->skip(max(0, ($page - 1) * $limit))
            ->limit($limit)
            ->get());
    }

    public static function searchCount(string $query): int
    {
        if ($query === '') {
            return 0;
        }

        try {
            return self::searchQuery($query)->count();
        } catch (Throwable) {
            return 0;
        }
    }

    public static function pageCount(int $total, int $perPage): int
    {
        return max(1, (int) ceil($total / max(1, $perPage)));
    }

    protected static function periodQuery(?string $year, ?string $month)
    {
        $query = Post::publiclyVisible()
            ->with(['categories.term', 'tags.term', 'meta'])
            ->orderBy('post_date', 'desc')
            ->orderBy('ID', 'desc');
        if ($year) {
            $query->whereYear('post_date', $year);
        }
        if ($month) {
            $query->whereMonth('post_date', $month);
        }

        return $query;
    }

    protected static function searchQuery(string $query)
    {
        return Post::publiclyVisible()
            ->where(function ($q) use ($query) {
                $q->where('post_title', 'like', '%' . $query . '%')
                    ->orWhere('post_content', 'like', '%' . $query . '%');
            });
    }

    protected static function query(callable $callback): Collection
    {
        try {
            $result = $callback();

            return $result instanceof Collection ? $result : collect($result);
        } catch (Throwable) {
            return collect();
        }
    }
}
