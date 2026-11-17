@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <h1>Каталог видеоигр</h1>
    <p>Проект по разработке веб-приложения на Laravel: каталог компьютерных игр и студий-разработчиков в базе данных MySQL, а также форма обратной связи.</p>

    <div style="margin: 18px 0;">
        <a href="{{ route('games.index') }}" class="btn">Каталог игр</a>
        <a href="{{ route('developers.index') }}" class="btn btn-secondary">Студии</a>
        <a href="{{ route('feedback.create') }}" class="btn btn-secondary">Обратная связь</a>
    </div>

    <h2>Свежие игры в каталоге</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Студия</th>
                    <th>Жанры</th>
                    <th>Год</th>
                    <th>Цена</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentGames as $game)
                    <tr>
                        <td><a href="{{ route('games.show', $game) }}">{{ $game->title }}</a></td>
                        <td><a href="{{ route('developers.show', $game->developer) }}">{{ $game->developer->name }}</a></td>
                        <td>
                            @foreach($game->genres as $genre)
                                <span class="badge">{{ $genre->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $game->release_year ?? '—' }}</td>
                        <td class="nowrap">{{ $game->formatted_price }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
