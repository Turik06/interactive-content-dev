@extends('layouts.app')

@section('title', 'Добавить студию')

@section('content')
    <div class="page-header">
        <h1>Добавить студию</h1>
        <a href="{{ route('developers.index') }}" class="btn btn-secondary">&larr; Ко всем студиям</a>
    </div>

    <form action="{{ route('developers.store') }}" method="POST" class="form-box">
        @csrf

        <div class="form-group">
            <label for="name">Название студии:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="country">Страна:</label>
            <input type="text" id="country" name="country" value="{{ old('country') }}">
        </div>

        <div class="form-group">
            <label for="founded_year">Год основания:</label>
            <input type="number" id="founded_year" name="founded_year" value="{{ old('founded_year') }}">
        </div>

        <div class="form-group">
            <label for="description">Описание студии:</label>
            <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <div style="margin-top: 18px;">
            <button type="submit" class="btn">Создать студию</button>
            <a href="{{ route('developers.index') }}" class="btn btn-secondary" style="margin-left: 8px;">Отмена</a>
        </div>
    </form>
@endsection
