@extends('frontend.gorod.layout')

@section('title', $title)
@section('description', $title . ' — GOROD MAGAZINE')

@section('content')
<div class="gorod-banner">
    <h1>{{ $title }}</h1>
</div>
<div class="gorod-wrap gorod-split">
    <div>
        <div class="gorod-cards">
            @forelse($posts as $index => $post)
                @php $image = \App\Support\GorodJournal::imageUrl($post); @endphp
                <article class="gorod-card {{ $index === 0 ? 'wide' : '' }}">
                    @if($image)
                        <a href="{{ \App\Support\GorodJournal::postUrl($post) }}"><img src="{{ $image }}" alt="{{ $post->post_title }}"></a>
                    @endif
                    <h2><a href="{{ \App\Support\GorodJournal::postUrl($post) }}">{{ $post->post_title }}</a></h2>
                    <div class="gorod-meta">On: {{ \App\Support\GorodJournal::dateLabel($post->post_date) }} / In: {{ \App\Support\GorodJournal::categoryNames($post) ?: $title }}</div>
                    <p>{{ \App\Support\GorodJournal::excerpt($post) }}</p>
                    <a class="gorod-read" href="{{ \App\Support\GorodJournal::postUrl($post) }}">Читать</a>
                    <div class="gorod-views">{{ \App\Support\GorodJournal::formatViews(\App\Support\GorodJournal::views($post)) }} Статью уже прочитали</div>
                </article>
            @empty
                <p class="gorod-empty">В этой рубрике пока нет материалов.</p>
            @endforelse
        </div>
        @if($pages > 1)
            @php
                $pagerBase = rtrim($pagerBase ?? url('/category/' . $path), '/');
                $pagerJoin = str_contains($pagerBase, '?') ? '&' : '/?';
            @endphp
            <nav class="gorod-pager" aria-label="Страницы рубрики">
                @for($i = 1; $i <= $pages; $i++)
                    @if($i === $page)
                        <span>{{ $i }}</span>
                    @else
                        <a href="{{ $pagerBase . $pagerJoin . 'page=' . $i }}">{{ $i }}</a>
                    @endif
                @endfor
            </nav>
        @endif
    </div>
    @include('frontend.gorod.partials.sidebar')
</div>
@endsection
