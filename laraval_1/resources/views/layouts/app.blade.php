<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Приложение')</title>
    <!-- Стили приложения -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="container">
        <!-- Вставка хедера (логотип и навигация) -->
        @include('partials.header')

        <!-- Основной контент страницы -->
        <main>
            @yield('content')
        </main>

        <!-- Вставка футера -->
        @include('partials.footer')
    </div>

</body>
</html>
