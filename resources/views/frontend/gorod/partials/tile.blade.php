@php
    $image = \App\Support\GorodJournal::imageUrl($post);
@endphp
<a class="gorod-tile {{ !empty($large) ? 'large' : '' }}" href="{{ \App\Support\GorodJournal::postUrl($post) }}">
    @if($image)
        <img src="{{ $image }}" alt="{{ $post->post_title }}">
    @else
        <div class="gorod-ph"></div>
    @endif
    <span>{{ $post->post_title }}</span>
</a>
