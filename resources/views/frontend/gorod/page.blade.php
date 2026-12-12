@extends('frontend.gorod.layout')

@section('title', ($title ?? 'GOROD MAGAZINE') . ' — GOROD MAGAZINE')

@section('content')
<div class="gorod-banner">
    <h1>{{ $title }}</h1>
</div>
<div class="gorod-wrap gorod-split">
    <div class="gorod-page-body">
        @if(isset($page))
            {!! \App\Helpers\ContentHelper::getContent($page) !!}
        @else
            {!! \App\Helpers\HtmlPurifierHelper::clean($body ?? '') !!}
        @endif
    </div>
    @include('frontend.gorod.partials.sidebar')
</div>
@endsection
