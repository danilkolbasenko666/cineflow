{{-- Шапка сайта CineFlow --}}
<nav class="navbar navbar-expand-lg fixed-top cine-navbar py-3">
    <div class="container">
        {{-- Логотип --}}
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="{{ route('home') }}"
           style="font-family:'Space Grotesk',sans-serif; color:#fff;">
            CineFlow <span class="text-amber">•</span>
        </a>

        {{-- Мобильная кнопка --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            {{-- Навигация --}}
            <ul class="navbar-nav mx-auto gap-lg-4">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}"
                       href="{{ route('catalog.index') }}">Найти автора</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#how-it-works">Как это работает</a>
                </li>
                <li class="nav-item">
                    @auth
                        @if(auth()->user()->role === 'author')
                            <a class="nav-link" href="{{ route('author.dashboard') }}">Мой кабинет</a>
                        @elseif(auth()->user()->role === 'client')
                            <a class="nav-link" href="{{ route('authors.switch') }}">Стать автором</a>
                        @else
                            <a class="nav-link" href="{{ route('home') }}">Стать автором</a>
                        @endif
                    @else
                        <a class="nav-link" href="{{ route('register', ['role' => 'author']) }}">Стать автором</a>
                    @endauth
                </li>
            </ul>

            {{-- Правая часть --}}
            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button type="button" class="city-dropdown-toggle dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ session('selected_city', 'Москва') }}
                    </button>
                    <ul class="dropdown-menu city-dropdown-menu">
                        @foreach(\App\Models\City::all() as $city)
                            <li>
                                <a class="dropdown-item {{ session('selected_city') === $city->name ? 'active' : '' }}"
                                href="{{ route('set.city', $city->name) }}">
                                    {{ $city->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @auth
                    {{-- Пользователь авторизован --}}
                    <div class="dropdown">
                        <button class="btn btn-amber btn-sm dropdown-toggle d-inline-flex align-items-center gap-2"
                                data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Личный кабинет</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Выйти</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    {{-- Гость --}}
                    <a href="{{ route('login') }}" class="btn btn-amber btn-sm d-inline-flex align-items-center gap-2">
                        Войти <i class="bi bi-arrow-right"></i>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>