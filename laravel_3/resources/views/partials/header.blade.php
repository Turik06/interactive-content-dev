<header>
    <div class="header-top">
        <a href="{{ route('home') }}" class="logo-link">
            <span class="logo-text">Блог</span>
        </a>
    </div>
    <nav>
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Лента</a>
        @if(Route::has('admin.posts.index'))
            <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">Посты (админка)</a>
        @endif
        @if(Route::has('admin.comments.index'))
            <a href="{{ route('admin.comments.index') }}" class="{{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">Модерация комментариев</a>
        @endif
    </nav>
</header>
