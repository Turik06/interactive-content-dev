@extends('layouts.app')

@section('title', 'Оставить отзыв или заявку')

@section('content')
    <div class="card">
        <h1>Форма обратной связи</h1>
        <p>Заполните поля формы. После отправки данные пройдут серверную валидацию и сохранятся в отдельный JSON-файл.</p>

        <!-- Сообщение об успешной отправке (flash-сообщение из контроллера) -->
        @if(session('success'))
            <div class="alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- Общий блок ошибок, если валидация не пройдена -->
        @if($errors->any())
            <div class="alert-danger">
                <strong>Пожалуйста, исправьте следующие ошибки:</strong>
                <ul style="margin-top: 8px; margin-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Форма отправки с POST-запросом -->
        <form action="{{ route('feedback.store') }}" method="POST">
            <!-- Токен защиты от межсайтовой подделки запросов (CSRF) -->
            @csrf

            <!-- Поле: Имя -->
            <div class="form-group">
                <label for="name">Ваше имя *</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}" 
                    class="@error('name') input-error @enderror" 
                    placeholder="Например: Иван Иванов"
                >
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Поле: Email -->
            <div class="form-group">
                <label for="email">Электронная почта *</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    class="@error('email') input-error @enderror" 
                    placeholder="example@mail.ru"
                >
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Поле: Тема обращения -->
            <div class="form-group">
                <label for="topic">Тема обращения *</label>
                <select id="topic" name="topic" class="@error('topic') input-error @enderror">
                    <option value="">-- Выберите тему --</option>
                    <option value="Вопрос по лабораторной работе" {{ old('topic') == 'Вопрос по лабораторной работе' ? 'selected' : '' }}>Вопрос по лабораторной работе</option>
                    <option value="Предложение по проекту" {{ old('topic') == 'Предложение по проекту' ? 'selected' : '' }}>Предложение по проекту</option>
                    <option value="Отзыв о курсе" {{ old('topic') == 'Отзыв о курсе' ? 'selected' : '' }}>Отзыв о курсе</option>
                    <option value="Другое" {{ old('topic') == 'Другое' ? 'selected' : '' }}>Другое</option>
                </select>
                @error('topic')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Поле: Сообщение -->
            <div class="form-group">
                <label for="message">Текст сообщения *</label>
                <textarea 
                    id="message" 
                    name="message" 
                    rows="5" 
                    class="@error('message') input-error @enderror" 
                    placeholder="Введите ваше сообщение..."
                >{{ old('message') }}</textarea>
                @error('message')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Кнопка отправки -->
            <button type="submit">Отправить данные</button>
        </form>
    </div>
@endsection
