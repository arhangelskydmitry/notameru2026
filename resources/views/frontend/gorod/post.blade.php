@extends('frontend.gorod.layout')

@section('title', $post->post_title . ' — GOROD MAGAZINE')
@section('description', \App\Support\GorodJournal::excerpt($post, 160))
@section('canonical', \App\Support\GorodJournal::postUrl($post))

@section('content')
@php
    $image = \App\Support\GorodJournal::imageUrl($post);
    $cats = $post->categories->map(fn ($taxonomy) => optional($taxonomy->term)->name)->filter()->implode(', ');
    $tags = $post->tags->map(fn ($taxonomy) => optional($taxonomy->term)->name)->filter()->implode(', ');
    $url = \App\Support\GorodJournal::postUrl($post);
@endphp
<div class="gorod-wrap gorod-split">
    <article class="gorod-article">
        <div class="gorod-article-titlebox">
            <h1>{{ $post->post_title }}</h1>
            <div class="gorod-meta">
                IN: {{ $cats ?: 'журнал' }}
                @if($tags) / TAGGED: {{ $tags }} @endif
                / WITH: 0 COMMENTS
            </div>
        </div>
        @if($image)
            <img class="featured" src="{{ $image }}" alt="{{ $post->post_title }}">
        @endif
        <div class="gorod-article-body">
            {!! \App\Helpers\ContentHelper::getContent($post) !!}
        </div>
        <div class="gorod-views">{{ \App\Support\GorodJournal::formatViews(\App\Support\GorodJournal::views($post)) }} Статью уже прочитали</div>
        <div class="gorod-share">
            Отправить другу:
            <a href="https://vk.com/share.php?url={{ urlencode($url) }}" target="_blank" rel="noopener">VK</a>
            <a href="https://connect.ok.ru/offer?url={{ urlencode($url) }}" target="_blank" rel="noopener">OK</a>
            <a href="https://t.me/share/url?url={{ urlencode($url) }}" target="_blank" rel="noopener">Telegram</a>
            <a href="https://wa.me/?text={{ urlencode($post->post_title . ' ' . $url) }}" target="_blank" rel="noopener">WhatsApp</a>
        </div>
        <section class="gorod-comments">
            <h2>0 КОММЕНТАРИЕВ</h2>
            <p>Оставьте первый комментарий!</p>
        </section>
    </article>
    @include('frontend.gorod.partials.sidebar')
</div>
@endsection
