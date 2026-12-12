@extends('frontend.gorod.layout')

@section('title', ($query !== '' ? 'Поиск: ' . $query : 'Поиск') . ' — GOROD MAGAZINE')

@section('content')
<div class="gorod-banner">
    <h1>поиск</h1>
</div>
<div class="gorod-wrap gorod-split">
    <div>
        <form action="{{ route('search') }}" method="GET" style="margin-bottom: 22px;">
            <input type="search" name="s" value="{{ $query }}" placeholder="Поиск по журналу" style="width:100%;padding:10px;border:1px solid #ddd;">
        </form>
        <div class="gorod-cards">
            @forelse($posts as $post)
                <article class="gorod-card">
                    <h2><a href="{{ \App\Support\GorodJournal::postUrl($post) }}">{{ $post->post_title }}</a></h2>
                    <p>{{ \App\Support\GorodJournal::excerpt($post) }}</p>
                    <a class="gorod-read" href="{{ \App\Support\GorodJournal::postUrl($post) }}">ЧИТАТЬ</a>
                </article>
            @empty
                <p class="gorod-empty">{{ $query === '' ? 'Введите запрос.' : 'Ничего не найдено.' }}</p>
            @endforelse
        </div>
        @if(($pages ?? 1) > 1)
            <nav class="gorod-pager" aria-label="Страницы поиска">
                @for($i = 1; $i <= $pages; $i++)
                    @if($i === $page)
                        <span>{{ $i }}</span>
                    @else
                        <a href="{{ route('search', ['s' => $query, 'page' => $i]) }}">{{ $i }}</a>
                    @endif
                @endfor
            </nav>
        @endif
    </div>
    @include('frontend.gorod.partials.sidebar')
</div>
@endsection
