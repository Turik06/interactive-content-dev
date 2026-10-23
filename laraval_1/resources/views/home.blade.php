@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <div class="card">
        <h1>Добро пожаловать в веб-приложение на Laravel!</h1>
        <p>Данный проект разработан в рамках домашнего задания «Laravel: Начало».</p>
        <p>В проекте реализованы базовые возможности фреймворка Laravel:</p>
        <ul style="margin-left: 20px; margin-bottom: 20px;">
            <li>Маршрутизация запросов (GET и POST);</li>
            <li>Контроллеры для разделения бизнес-логики;</li>
            <li>Шаблонизатор Blade с базовым лейаутом, секциями и вставками (хедера и футера);</li>
            <li>Форма с защитой от CSRF и серверной валидацией данных;</li>
            <li>Сохранение отправленных форм в уникальные JSON-файлы;</li>
            <li>Страница со сводной таблицей всех сохраненных записей.</li>
        </ul>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('feedback.create') }}" class="btn">Перейти к форме</a>
            <a href="{{ route('feedback.index') }}" class="btn" style="background-color: #475569;">Посмотреть таблицу</a>
        </div>
    </div>
@endsection
