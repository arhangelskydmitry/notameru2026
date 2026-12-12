@extends('frontend.gorod.layout')

@section('title', ($title ?? 'GOROD MAGAZINE') . ' — GOROD MAGAZINE')

@section('content')
<div class="gorod-banner">
    <h1>{{ $title }}</h1>
</div>
<div class="gorod-wrap gorod-split">
    <div class="gorod-page-body">
        {!! $body !!}
    </div>
    @include('frontend.gorod.partials.sidebar')
</div>
@endsection
