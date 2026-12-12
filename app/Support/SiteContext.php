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
        return (string) config('site.name', config('app.name', 'Нота Миру'));
    }

    public static function nameRu(): string
    {
        return (string) config('site.name_ru', self::name());
    }

    public static function tagline(): string
    {
        return (string) config('site.tagline', '');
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
