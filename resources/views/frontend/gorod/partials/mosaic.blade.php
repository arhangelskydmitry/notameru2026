@php
    $items = collect($posts)->values();
@endphp
@if($items->isEmpty())
    <p class="gorod-empty">В этой рубрике пока нет материалов.</p>
@else
    <div class="gorod-mosaic">
        @if($items->get(0))
            @include('frontend.gorod.partials.tile', ['post' => $items->get(0), 'large' => true])
        @endif
        @foreach($items->slice(1, 4) as $post)
            @include('frontend.gorod.partials.tile', ['post' => $post])
        @endforeach
    </div>
    @if($items->count() > 5)
        <div class="gorod-mosaic-row">
            @foreach($items->slice(5, 4) as $post)
                @include('frontend.gorod.partials.tile', ['post' => $post])
            @endforeach
        </div>
    @endif
@endif
