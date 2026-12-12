<div class="gorod-ticker">
    <div class="gorod-ticker-label">Рекомендуем</div>
    <div class="gorod-ticker-track">
        @forelse($posts as $post)
            @php $image = \App\Support\GorodJournal::imageUrl($post); @endphp
            <a class="gorod-ticker-item" href="{{ \App\Support\GorodJournal::postUrl($post) }}">
                @if($image)
                    <img src="{{ $image }}" alt="">
                @else
                    <div class="gorod-ph"></div>
                @endif
                <span>{{ $post->post_title }}</span>
            </a>
        @empty
            <div class="gorod-ticker-item"><span>Рекомендуем</span></div>
        @endforelse
    </div>
</div>
