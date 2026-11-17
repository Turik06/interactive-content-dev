<header>
    <div class="header-top">
        <a href="{{ route('home') }}" class="logo-link">
            <img src="{{ asset('img/irkutsk_coat_of_arms.svg') }}" alt="Герб" class="logo-img">
            <span class="logo-text">Каталог игр</span>
        </a>
    </div>
    <nav>
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
        <a href="{{ route('games.index') }}" class="{{ request()->routeIs('games.*') && !request()->routeIs('games.trash') && !request()->routeIs('games.create') ? 'active' : '' }}">Каталог игр</a>
        <a href="{{ route('games.create') }}" class="{{ request()->routeIs('games.create') ? 'active' : '' }}">Добавить игру</a>
        <a href="{{ route('developers.index') }}" class="{{ request()->routeIs('developers.*') ? 'active' : '' }}">Разработчики</a>
        <a href="{{ route('games.trash') }}" class="{{ request()->routeIs('games.trash') ? 'active' : '' }}">Корзина</a>
        <a href="{{ route('feedback.create') }}" class="{{ request()->routeIs('feedback.create') ? 'active' : '' }}">Обратная связь</a>
        <a href="{{ route('feedback.index') }}" class="{{ request()->routeIs('feedback.index') ? 'active' : '' }}">Таблица отзывов</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">О проекте</a>
    </nav>
</header>
