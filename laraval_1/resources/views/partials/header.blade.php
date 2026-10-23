<header>
    <div class="nav-container">
        <!-- Логотип приложения -->
        <a href="{{ route('home') }}" class="logo">
            💻 MyLaravelApp
        </a>

        <!-- Навигационное меню -->
        <nav>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">О проекте</a>
            <a href="{{ route('feedback.create') }}" class="{{ request()->routeIs('feedback.create') ? 'active' : '' }}">Оставить отзыв</a>
            <a href="{{ route('feedback.index') }}" class="{{ request()->routeIs('feedback.index') ? 'active' : '' }}">Таблица заявок</a>
        </nav>
    </div>
</header>
