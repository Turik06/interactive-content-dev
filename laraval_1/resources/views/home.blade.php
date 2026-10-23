@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <h1>Главная страница</h1>
    <p>Добро пожаловать. Это простое веб-приложение на фреймворке Laravel.</p>

    <p>Здесь вы можете отправить форму обратной связи, а также просмотреть все ранее сохраненные сообщения в виде сводной таблицы.</p>

    <div style="margin-top: 20px;">
        <a href="{{ route('feedback.create') }}" class="btn">Оставить отзыв</a>
        <a href="{{ route('feedback.index') }}" class="btn btn-secondary" style="margin-left: 8px;">Список записей</a>
    </div>
@endsection
