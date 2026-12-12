@extends('frontend.gorod.layout')

@section('title', 'Страница не найдена — GOROD MAGAZINE')
@section('robots', 'noindex, nofollow')

@section('content')
<div class="gorod-banner">
    <h1>страница не найдена</h1>
</div>
<div class="gorod-wrap">
    <p class="gorod-empty">Такой страницы нет в журнале. Откройте раздел из меню или вернитесь на <a href="{{ route('home') }}">главную</a>.</p>
</div>
@endsection
