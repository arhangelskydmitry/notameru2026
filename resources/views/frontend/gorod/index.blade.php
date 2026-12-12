@extends('frontend.gorod.layout')

@section('title', 'GOROD MAGAZINE')
@section('description', 'Женский журнал, новости шоубизнеса, психология, афиши, мода, красота и здоровье, отношения и жизнь в городе.')
@section('body_class', 'home')

@section('content')
<div class="gorod-wrap">
    <div class="gorod-featured">
        @forelse($featured as $post)
            @php $image = \App\Support\GorodJournal::imageUrl($post); @endphp
            <a href="{{ \App\Support\GorodJournal::postUrl($post) }}">
                @if($image)
                    <img src="{{ $image }}" alt="{{ $post->post_title }}">
                @else
                    <div class="gorod-ph"></div>
                @endif
                <h2>{{ $post->post_title }}</h2>
            </a>
        @empty
            @for($i = 0; $i < 4; $i++)
                <div>
                    <div class="gorod-ph"></div>
                    <h2>&nbsp;</h2>
                </div>
            @endfor
        @endforelse
    </div>

    @include('frontend.gorod.partials.ticker', ['posts' => $ticker])

    @foreach($blocks as $block)
        <section class="gorod-section">
            <h2>{{ $block['title'] }}</h2>
            @include('frontend.gorod.partials.mosaic', ['posts' => $block['posts']])
        </section>
    @endforeach

    <section class="gorod-section">
        <h2>GOROD в instagram</h2>
        <p class="gorod-empty">Лента Instagram подключается отдельно. Раздел оставлен на том же месте, что и на живом журнале.</p>
    </section>

    <section class="gorod-about">
        <h2>WEB ВЕРСИЯ ЖУРНАЛА НОВЫЙ ГОРОД — ОСТАВАЙТЕСЬ С НАМИ!</h2>
        <p>Gorod Magazine (Журнал Город) — Федеральный интерактивный женский журнал. В рубриках журнала ежедневно размещаются статьи: о последних модных трендах, обзоры и мнения экспертов моды, красоты и психологии, бьюти-советы на каждый день, новости звезд и эксклюзивные интервью с актерами и певцами. Новости мира шоу-бизнеса и выходы последних релизов — это (и не только) на сайте журнала Новый город.</p>
    </section>
</div>
@endsection
