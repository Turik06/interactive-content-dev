<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Каталог игр') — {{ config('app.name', 'Каталог игр') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        @include('partials.header')

        <main>
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert-danger">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>

        @include('partials.footer')
    </div>
</body>
</html>
