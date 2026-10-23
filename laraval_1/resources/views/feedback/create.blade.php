@extends('layouts.app')

@section('title', 'Форма обратной связи')

@section('content')
    <h1>Форма обратной связи</h1>
    <p>Заполните форму ниже. Данные будут проверены на сервере и сохранены в отдельный JSON-файл.</p>

    <!-- Сообщение об успешном сохранении -->
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Список ошибок валидации -->
    @if($errors->any())
        <div class="alert-danger">
            <strong>Ошибки при заполнении формы:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('feedback.store') }}" method="POST">
        @csrf

        <div class="form-field">
            <label for="name">Ваше имя:</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ old('name') }}" 
                class="@error('name') error-input @enderror"
            >
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="email">Email:</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email') }}" 
                class="@error('email') error-input @enderror"
            >
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="topic">Тема:</label>
            <select id="topic" name="topic" class="@error('topic') error-input @enderror">
                <option value="">-- Выберите тему --</option>
                <option value="Вопрос" {{ old('topic') == 'Вопрос' ? 'selected' : '' }}>Вопрос</option>
                <option value="Отзыв" {{ old('topic') == 'Отзыв' ? 'selected' : '' }}>Отзыв</option>
                <option value="Другое" {{ old('topic') == 'Другое' ? 'selected' : '' }}>Другое</option>
            </select>
            @error('topic')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-field">
            <label for="message">Сообщение:</label>
            <textarea 
                id="message" 
                name="message" 
                rows="5" 
                class="@error('message') error-input @enderror"
            >{{ old('message') }}</textarea>
            @error('message')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit">Отправить форму</button>
        </div>
    </form>
@endsection
