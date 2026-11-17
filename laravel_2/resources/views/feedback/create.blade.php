@extends('layouts.app')

@section('title', 'Форма обратной связи')

@section('content')
    <div class="page-header">
        <h1>Форма обратной связи</h1>
    </div>

    <p>Отправленные данные сохраняются в локальный JSON-файл на сервере (функционал 1-й лабораторной работы).</p>

    <form action="{{ route('feedback.store') }}" method="POST" class="form-box">
        @csrf

        <div class="form-group">
            <label for="name">Ваше имя:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Электронная почта:</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="topic">Тема сообщения:</label>
            <input type="text" id="topic" name="topic" value="{{ old('topic') }}" required>
            @error('topic')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="message">Текст сообщения:</label>
            <textarea id="message" name="message" rows="4" required>{{ old('message') }}</textarea>
            @error('message')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 18px;">
            <button type="submit" class="btn">Отправить отзыв</button>
            <a href="{{ route('feedback.index') }}" class="btn btn-secondary" style="margin-left: 8px;">Список отзывов</a>
        </div>
    </form>
@endsection
