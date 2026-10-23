<header>
    <div class="header-top">
        <a href="{{ route('home') }}" class="logo-link">
            <img src="{{ asset('img/irkutsk_coat_of_arms.svg') }}" alt="Герб Иркутской области" class="logo-img">
            <span class="logo-text">Feedback App</span>
        </a>
    </div>
    <nav>
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">О проекте</a>
        <a href="{{ route('feedback.create') }}" class="{{ request()->routeIs('feedback.create') ? 'active' : '' }}">Форма обратной связи</a>
        <a href="{{ route('feedback.index') }}" class="{{ request()->routeIs('feedback.index') ? 'active' : '' }}">Таблица данных</a>
    </nav>
</header>
