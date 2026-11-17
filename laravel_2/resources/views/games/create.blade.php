@extends('layouts.app')

@section('title', 'Добавить игру')

@section('content')
    <div class="page-header">
        <h1>Добавить игру</h1>
        <a href="{{ route('games.index') }}" class="btn btn-secondary">&larr; Ко всем играм</a>
    </div>

    <form action="{{ route('games.store') }}" method="POST" class="form-box">
        @csrf

        <div class="form-group">
            <label for="title">Название игры:</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
            @error('title')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="developer_id">Студия-разработчик:</label>
            <select id="developer_id" name="developer_id" required>
                <option value="">-- Выберите разработчика --</option>
                @foreach ($developers as $dev)
                    <option value="{{ $dev->id }}" @selected((int) old('developer_id') === $dev->id)>{{ $dev->name }}</option>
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
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}" @checked(is_array(old('genres')) && in_array($genre->id, old('genres')))>
                        {{ $genre->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="form-group">
            <label for="price">Цена (руб):</label>
            <input type="number" id="price" name="price" step="1" value="{{ old('price', '0') }}" required>
            @error('price')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="release_year">Год выпуска:</label>
            <input type="number" id="release_year" name="release_year" value="{{ old('release_year', date('Y')) }}">
        </div>

        <div class="form-group">
            <label for="description">Описание:</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', '1') == '1')>
                Опубликовать в каталоге
            </label>
        </div>

        <div style="margin-top: 18px;">
            <button type="submit" class="btn">Сохранить</button>
            <a href="{{ route('games.index') }}" class="btn btn-secondary" style="margin-left: 8px;">Отмена</a>
        </div>
    </form>
@endsection
