<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{!! trim($__env->yieldContent('title', 'GOROD MAGAZINE')) !!}</title>
    <meta name="description" content="{!! trim($__env->yieldContent('description', site_tagline())) !!}">
    <meta name="robots" content="{{ site_robots(trim($__env->yieldContent('robots'))) }}">
    @php $canonical = trim($__env->yieldContent('canonical')); @endphp
    <link rel="canonical" href="{!! $canonical !== '' ? $canonical : e(\App\Support\GorodJournal::canonicalUrl()) !!}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,700;1,400&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/gorod-magazine.css') }}">
    @stack('meta')
</head>
<body class="gorod-journal @yield('body_class')">
    <header class="gorod-header">
        <div class="gorod-wrap">
            <div class="gorod-header-row">
                <a class="gorod-logo" href="{{ route('home') }}">GOROD MAGAZINE</a>
                <div class="gorod-header-aside">
                    @include('frontend.gorod.partials.social')
                    <form class="gorod-search" action="{{ route('search') }}" method="get" role="search">
                        <input type="search" name="s" value="{{ request('s', request('q')) }}" placeholder="Поиск" aria-label="Поиск по журналу">
                        <button type="submit" aria-label="Искать">⌕</button>
                    </form>
                </div>
            </div>
        </div>
        <nav class="gorod-nav" aria-label="Разделы журнала">
            <div class="gorod-wrap">
                <button class="gorod-menu-toggle" type="button" aria-expanded="false" aria-label="Menu"><span></span><span></span><span></span></button>
                <ul class="gorod-nav-list">
                    @foreach(\App\Support\GorodJournal::menu() as $item)
                        @php
                            $current = request()->is(trim($item['url'], '/')) || ($item['url'] === '/' && request()->is('/'));
                            if (!empty($item['children'])) {
                                foreach ($item['children'] as $child) {
                                    if (request()->is(trim($child['url'], '/'))) $current = true;
                                }
                            }
                        @endphp
                        <li class="{{ $current ? 'is-current' : '' }}">
                            <a href="{{ \App\Support\GorodJournal::menuUrl($item['url']) }}">{{ $item['label'] }}@if(!empty($item['children'])) <span class="gorod-caret" aria-hidden="true">▾</span>@endif</a>
                            @if(!empty($item['children']))
                                <ul>
                                    @foreach($item['children'] as $child)
                                        <li><a href="{{ \App\Support\GorodJournal::menuUrl($child['url']) }}">{{ $child['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    @php $footerPosts = \App\Support\GorodJournal::latest(9); @endphp
    <div class="gorod-wrap">
        @include('frontend.gorod.partials.ticker', ['posts' => $footerPosts])
        @include('frontend.gorod.partials.mosaic', ['posts' => $footerPosts])
    </div>

    <footer class="gorod-footer">
        <div class="gorod-footer-bar">GOROD MAGAZINE</div>
        <div class="gorod-footer-social">
            @include('frontend.gorod.partials.social', ['footer' => true])
        </div>
        <p class="gorod-footer-note">{{ config('gorod.footer_note') }}</p>
    </footer>
    <script src="{{ asset('js/gorod-magazine.js') }}"></script>
</body>
</html>
