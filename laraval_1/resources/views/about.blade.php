@extends('layouts.app')

@section('title', 'О проекте')

@section('content')
    <div class="card">
        <h1>О проекте</h1>
        <p><strong>Дисциплина:</strong> Технологии создания и отладки сценариев интерактивного контента</p>
        <p><strong>Тема задания:</strong> Laravel: Начало</p>
        <p><strong>Преподаватель:</strong> Шабалин</p>
        <hr style="margin: 15px 0; border: none; border-top: 1px solid #e2e8f0;">
        <h2>Используемый стек:</h2>
        <ul style="margin-left: 20px;">
            <li>PHP 8.2+</li>
            <li>Laravel Framework</li>
            <li>Blade Template Engine</li>
            <li>Хранилище файлов: локальный диск (JSON-файлы)</li>
        </ul>
    </div>
@endsection
