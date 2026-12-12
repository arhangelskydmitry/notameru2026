@php
    $items = config('gorod.social', []);
    if (!empty($footer)) {
        $items = array_values(array_filter($items, fn ($item) => in_array($item['icon'], ['vk', 'twitter', 'instagram'], true)));
        usort($items, fn ($a, $b) => array_search($a['icon'], ['vk', 'twitter', 'instagram'], true) <=> array_search($b['icon'], ['vk', 'twitter', 'instagram'], true));
    }
@endphp
<div class="gorod-social">
    @foreach($items as $item)
        <a class="{{ $item['icon'] }}" href="{{ $item['url'] }}" target="_blank" rel="noopener" aria-label="{{ $item['label'] }}">
            @if($item['icon'] === 'vk')
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.2 17.5h1.5s.5-.1.7-.4c.2-.3.2-.8.2-.8s0-2.4 1.1-2.8c1.1-.3 2.5 2.3 4 3.3 1.1.8 2 .6 2 .6l4-.1s2.1-.1 1.1-1.8c-.1-.1-.6-1.3-3.1-3.6-2.6-2.4-2.3-2-.1-6.2 1.6-2.9 2.2-4.7 2-5.5-.2-.7-1.4-.5-1.4-.5h-4.5s-.3 0-.6.1c-.2.1-.4.4-.4.4s-.7 1.9-1.7 3.5c-2 3.4-2.8 3.6-3.1 3.4-.8-.5-.6-2-.6-3.1 0-3.4.5-4.8-1-5.2-.5-.1-.9-.2-2.1-.2-1.6 0-3 .1-3.8.4-.5.2-.9.7-.7.7.3 0 1 .2 1.4.7.5.6.5 2 .5 2s.3 4.2-.7 4.7c-.7.4-1.6-.4-3.6-3.7-.9-1.6-1.6-3.3-1.6-3.3s-.1-.3-.4-.5c-.3-.2-.8-.2-.8-.2H2.4S1.6 4 1.9 4.8c.3 1.4 3.3 7.6 7 11.1 3.4 3.2 7.3 3 7.3 3z"/></svg>
            @elseif($item['icon'] === 'instagram')
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4zm10 2H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm-5 3.2A3.8 3.8 0 1 1 8.2 12 3.8 3.8 0 0 1 12 8.2zm0 2A1.8 1.8 0 1 0 13.8 12 1.8 1.8 0 0 0 12 10.2zM17.2 6.4a1 1 0 1 1-1 1 1 1 0 0 1 1-1z"/></svg>
            @elseif($item['icon'] === 'twitter')
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M21 7.2c-.6.3-1.3.5-2 .6a3.4 3.4 0 0 0 1.5-1.9 6.8 6.8 0 0 1-2.2.8 3.4 3.4 0 0 0-5.8 3.1A9.6 9.6 0 0 1 4.8 6a3.4 3.4 0 0 0 1 4.5 3.3 3.3 0 0 1-1.5-.4v.1a3.4 3.4 0 0 0 2.7 3.3 3.5 3.5 0 0 1-1.5.1 3.4 3.4 0 0 0 3.2 2.4A6.8 6.8 0 0 1 3 17.5a9.6 9.6 0 0 0 5.2 1.5c6.3 0 9.7-5.2 9.7-9.7v-.4A6.8 6.8 0 0 0 21 7.2z"/></svg>
            @else
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"/></svg>
            @endif
        </a>
    @endforeach
</div>

