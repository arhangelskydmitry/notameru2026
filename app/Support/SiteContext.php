<?php

namespace App\Support;

use Illuminate\Http\Request;

class SiteContext
{
    public static function brand(): string
    {
        return (string) config('site.brand', 'notame');
    }

    public static function isGorod(): bool
    {
        return self::brand() === 'gorod';
    }

    public static function name(): string
    {
        $name = trim((string) config('site.name', ''));
        if ($name !== '') {
            return $name;
        }

        return self::isGorod() ? 'GOROD MAGAZINE' : 'Нота Миру';
    }

    public static function nameRu(): string
    {
        $name = trim((string) config('site.name_ru', ''));
        if ($name !== '') {
            return $name;
        }

        return self::isGorod() ? 'Журнал Город' : self::name();
    }

    public static function tagline(): string
    {
        $tagline = trim((string) config('site.tagline', ''));
        if ($tagline !== '') {
            return $tagline;
        }

        return self::isGorod()
            ? 'Федеральный интернет-журнал: культура, мода, красота и жизнь города'
            : 'Новости музыки, культуры и шоу-бизнеса';
    }

    public static function publicBaseUrl(): string
    {
        $url = rtrim((string) config('app.url', ''), '/');
        if ($url !== '') {
            return $url;
        }

        return self::isGorod() ? 'https://notame.pro' : 'https://notame.ru';
    }

    public static function robotsDirective(): string
    {
        return (string) config('site.robots', 'noindex, nofollow, noarchive, nosnippet');
    }

    public static function isStagingHost(?string $host = null): bool
    {
        $host = strtolower((string) ($host ?? request()->getHost()));
        $host = preg_replace('/:\d+$/', '', $host) ?: $host;

        foreach ((array) config('site.staging_hosts', []) as $stagingHost) {
            $stagingHost = strtolower((string) $stagingHost);
            if ($stagingHost === '') {
                continue;
            }

            if ($host === $stagingHost || str_ends_with($host, '.' . $stagingHost)) {
                return true;
            }
        }

        return false;
    }

    public static function shouldNoIndex(?Request $request = null): bool
    {
        if (self::isStagingHost($request?->getHost())) {
            return true;
        }

        return (bool) config('site.noindex', false);
    }

    public static function publicRobots(?string $pageRobots = null): string
    {
        if (self::shouldNoIndex()) {
            return self::robotsDirective();
        }

        $pageRobots = trim((string) $pageRobots);

        return $pageRobots !== '' ? $pageRobots : 'index, follow';
    }
}
