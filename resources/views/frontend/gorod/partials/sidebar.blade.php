@php
    $sidePosts = \App\Support\GorodJournal::latest(12);
@endphp
<aside class="gorod-sidebar">
    <div class="gorod-side-grid">
        @foreach($sidePosts->take(4) as $post)
            @include('frontend.gorod.partials.tile', ['post' => $post])
        @endforeach
    </div>
    <div class="gorod-side-grid">
        @foreach($sidePosts->slice(4, 4) as $post)
            @include('frontend.gorod.partials.tile', ['post' => $post])
        @endforeach
    </div>
    @if($sidePosts->get(8))
        @php $lead = $sidePosts->get(8); @endphp
        <div class="gorod-side-card">
            <h3><a href="{{ \App\Support\GorodJournal::postUrl($lead) }}">{{ $lead->post_title }}</a></h3>
            <p>{{ \App\Support\GorodJournal::excerpt($lead, 140) }}</p>
        </div>
    @endif
    @foreach($sidePosts->slice(9, 3) as $post)
        @php $image = \App\Support\GorodJournal::imageUrl($post); @endphp
        <a class="gorod-side-row" href="{{ \App\Support\GorodJournal::postUrl($post) }}">
            @if($image)
                <img src="{{ $image }}" alt="">
            @else
                <div class="gorod-ph"></div>
            @endif
            <span>{{ $post->post_title }}</span>
        </a>
    @endforeach
    <h3 class="gorod-side-title"><a href="{{ \App\Support\GorodJournal::menuUrl('/redakciya/') }}">Интерактивная версия журнала Журнала Новый Город</a></h3>
</aside>
