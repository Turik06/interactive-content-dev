<footer>
    <div>&copy; {{ date('Y') }} {{ config('app.name', 'Каталог игр') }}</div>
    <div>
        <a href="{{ url('/api/games') }}" target="_blank">API Игр</a> |
        <a href="{{ url('/api/developers') }}" target="_blank">API Студий</a>
    </div>
</footer>
