<?php

use App\Support\SiteContext;

if (! function_exists('site_name')) {
    function site_name(): string
    {
        return SiteContext::name();
    }
}

if (! function_exists('site_name_ru')) {
    function site_name_ru(): string
    {
        return SiteContext::nameRu();
    }
}

if (! function_exists('site_tagline')) {
    function site_tagline(): string
    {
        return SiteContext::tagline();
    }
}

if (! function_exists('site_noindex')) {
    function site_noindex(): bool
    {
        return SiteContext::shouldNoIndex();
    }
}

if (! function_exists('site_robots')) {
    function site_robots(?string $pageRobots = null): string
    {
        return SiteContext::publicRobots($pageRobots);
    }
}
