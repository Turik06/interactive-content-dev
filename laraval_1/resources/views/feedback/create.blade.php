@extends('layouts.app')

@section('title', 'Форма обратной связи')

@section('content')
    <h1>Форма обратной связи</h1>
    <p>Заполните форму ниже. Данные пройдут серверную валидацию и сохранятся в уникальный JSON-файл.</p>

    <!-- Сообщение об успешном сохранении -->
    @if(session('success'))
        <div class="alert-success">
            <strong>Успешно!</strong> {{ session('success') }}
        </div>
    @endif

    <!-- Список ошибок валидации -->
    @if($errors->any())
        <div class="alert-danger">
            <strong>Пожалуйста, исправьте следующие ошибки:</strong>
            <ul style="margin-top: 8px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('feedback.store') }}" method="POST">
        @csrf

        <div class="form-field">
            <label for="name">Ваше имя *</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ old('name') }}" 
                class="@error('name') error-input @enderror"
                placeholder="Иван Иванов"
            >
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="email">Электронная почта *</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email') }}" 
                class="@error('email') error-input @enderror"
                placeholder="ivan@example.ru"
            >
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="topic">Тема обращения *</label>
            <select id="topic" name="topic" class="@error('topic') error-input @enderror">
                <option value="">-- Выберите тему --</option>
                <option value="Вопрос по лабораторной работе" {{ old('topic') == 'Вопрос по лабораторной работе' ? 'selected' : '' }}>Вопрос по лабораторной работе</option>
                <option value="Отзыв о задании" {{ old('topic') == 'Отзыв о задании' ? 'selected' : '' }}>Отзыв о задании</option>
                <option value="Предложение по проекту" {{ old('topic') == 'Предложение по проекту' ? 'selected' : '' }}>Предложение по проекту</option>
                <option value="Другое" {{ old('topic') == 'Другое' ? 'selected' : '' }}>Другое</option>
            </select>
            @error('topic')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="message">Текст сообщения *</label>
            <textarea 
                id="message" 
                name="message" 
                rows="5" 
                class="@error('message') error-input @enderror"
                placeholder="Введите текст сообщения..."
            >{{ old('message') }}</textarea>
            @error('message')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="btn">Отправить форму</button>
        </div>
    </form>
@endsection
