@extends('layouts.app')

@section('title', 'Редактировать ' . $game->title)

@section('content')
    <div class="page-header">
        <h1>Редактирование: {{ $game->title }}</h1>
        <a href="{{ route('games.show', $game) }}" class="btn btn-secondary">&larr; Назад к игре</a>
    </div>

    <form action="{{ route('games.update', $game) }}" method="POST" class="form-box">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Название игры:</label>
            <input type="text" id="title" name="title" value="{{ old('title', $game->title) }}" required>
            @error('title')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="developer_id">Студия-разработчик:</label>
            <select id="developer_id" name="developer_id" required>
                @foreach ($developers as $dev)
                    <option value="{{ $dev->id }}" @selected((int) old('developer_id', $game->developer_id) === $dev->id)>{{ $dev->name }}</option>
                @endforeach
            </select>
            @error('developer_id')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Жанры:</label>
            <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 4px;">
                @foreach ($genres as $genre)
                    <label class="checkbox-label">
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}" @checked(in_array($genre->id, old('genres', $selectedGenres)))>
                        {{ $genre->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="form-group">
            <label for="price">Цена (руб):</label>
            <input type="number" id="price" name="price" step="1" value="{{ old('price', $game->price) }}" required>
            @error('price')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="release_year">Год выпуска:</label>
            <input type="number" id="release_year" name="release_year" value="{{ old('release_year', $game->release_year) }}">
        </div>

        <div class="form-group">
            <label for="description">Описание:</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $game->description) }}</textarea>
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $game->is_published))>
                Опубликовать в каталоге
            </label>
        </div>

        <div style="margin-top: 18px;">
            <button type="submit" class="btn">Сохранить</button>
            <a href="{{ route('games.show', $game) }}" class="btn btn-secondary" style="margin-left: 8px;">Отмена</a>
        </div>
    </form>
@endsection
