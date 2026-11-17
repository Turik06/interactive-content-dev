@extends('layouts.app')

@section('title', 'О проекте')

@section('content')
    <h1>О проекте</h1>
    <p>Веб-приложение разработано в рамках лабораторной работы по теме «Laravel: Работа с данными».</p>

    <h2>Что реализовано</h2>
    <ul>
        <li><strong>Модели Eloquent и миграции:</strong> <code>Game</code>, <code>Developer</code>, <code>Genre</code>, <code>Comment</code>.</li>
        <li><strong>Параметры моделей:</strong> настроены <code>$fillable</code> и <code>$casts</code> (типизация цены, года, рейтинга и статуса публикации).</li>
        <li><strong>Связи:</strong>
            <ul>
                <li><code>BelongsTo</code> и <code>HasMany</code> — отношение игры к студии-разработчику.</li>
                <li><code>BelongsToMany</code> — связь игр и жанров через сводную таблицу <code>game_genre</code>.</li>
                <li><code>MorphMany</code> / <code>MorphTo</code> — полиморфная связь комментариев как к играм, так и к разработчикам.</li>
            </ul>
        </li>
        <li><strong>Query Scopes:</strong> фильтрация по статусу публикации, жанру, студии и поисковой строке.</li>
        <li><strong>Мягкое удаление (SoftDeletes):</strong> для игр и комментариев с корзиной и восстановлением записей.</li>
        <li><strong>REST API:</strong> API контроллеры с возвратом JSON через API Resource (<code>/api/games</code>, <code>/api/developers</code>, <code>/api/genres</code>).</li>
        <li><strong>Данные 1-й лабораторной:</strong> форма обратной связи с сохранением в JSON и таблица записей.</li>
    </ul>

    <div style="margin-top: 20px;">
        <a href="{{ route('games.index') }}" class="btn">Каталог игр</a>
        <a href="{{ route('home') }}" class="btn btn-secondary" style="margin-left: 8px;">На главную</a>
    </div>
@endsection
