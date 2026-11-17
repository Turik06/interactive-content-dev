@extends('layouts.app')

@section('title', 'Каталог игр')

@section('content')
    <div class="page-header">
        <h1>Каталог игр</h1>
        <div>
            <a href="{{ route('games.trash') }}" class="btn btn-secondary">
                Корзина @if($trashCount > 0) ({{ $trashCount }}) @endif
            </a>
            <a href="{{ route('games.create') }}" class="btn">+ Добавить игру</a>
        </div>
    </div>

    <form action="{{ route('games.index') }}" method="GET" class="filter-box">
        <div class="filter-row">
            <div class="filter-item">
                <label for="search">Поиск:</label>
                <input type="search" id="search" name="search" value="{{ request('search') }}" placeholder="Название игры...">
            </div>

            <div class="filter-item">
                <label for="genre">Жанр:</label>
                <select id="genre" name="genre">
                    <option value="">Все жанры</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}" @selected((int) request('genre') === $genre->id)>{{ $genre->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label for="developer">Студия:</label>
                <select id="developer" name="developer">
                    <option value="">Все студии</option>
                    @foreach ($developers as $dev)
                        <option value="{{ $dev->id }}" @selected((int) request('developer') === $dev->id)>{{ $dev->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label class="checkbox-label">
                    <input type="checkbox" name="published_only" value="1" @checked(request('published_only', '1') == '1')>
                    Только опубликованные
                </label>
            </div>

            <div>
                <button type="submit" class="btn">Найти</button>
                <a href="{{ route('games.index') }}" class="btn btn-secondary">Сбросить</a>
            </div>
        </div>
    </form>

    @if ($games->isEmpty())
        <p>Игр по заданным условиям не найдено.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Студия</th>
                        <th>Жанры</th>
                        <th>Год</th>
                        <th>Статус</th>
                        <th>Цена</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($games as $game)
                        <tr>
                            <td><a href="{{ route('games.show', $game) }}"><strong>{{ $game->title }}</strong></a></td>
                            <td><a href="{{ route('developers.show', $game->developer) }}">{{ $game->developer->name }}</a></td>
                            <td>
                                @foreach ($game->genres as $genre)
                                    <span class="badge">{{ $genre->name }}</span>
                                @endforeach
                            </td>
                            <td>{{ $game->release_year ?? '—' }}</td>
                            <td>
                                @if($game->is_published)
                                    <span class="badge badge-status">В каталоге</span>
                                @else
                                    <span class="badge badge-draft">Черновик</span>
                                @endif
                            </td>
                            <td class="nowrap"><strong>{{ $game->formatted_price }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px;">
            {{ $games->links() }}
        </div>
    @endif
@endsection
