<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Личный кабинет — CineFlow')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/cineflow.css') }}" rel="stylesheet">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="dashboard-body">

    {{-- Верхняя панель --}}
    <header class="dashboard-topbar">
        <div class="container-fluid d-flex justify-content-between align-items-center px-4">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="dashboard-logo">CineFlow</span>
                <span class="text-muted-cine small">MOMENTS IN MOTION</span>
            </a>

            <div class="d-flex align-items-center gap-3">
                {{-- Уведомления --}}
                <button class="btn btn-link text-muted-cine position-relative">
                    <i class="bi bi-bell fs-5"></i>
                </button>

                {{-- Аватар + имя --}}
                <div class="dropdown">
                    <button class="btn btn-link p-0 d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <img src="{{ asset('image/' . auth()->user()->avatar) }}"
                             alt="{{ auth()->user()->name }}"
                             class="rounded-circle" width="36" height="36"
                             style="object-fit: cover;">
                        <span class="text-dark fw-semibold d-none d-md-block">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('home') }}">На сайт</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Выйти</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <div class="dashboard-wrapper">
        {{-- Sidebar --}}
        <aside class="dashboard-sidebar">
            <div class="sidebar-header">
                <span class="text-muted-cine small text-uppercase">Личный кабинет</span>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('client.orders') }}"
                   class="sidebar-link {{ request()->routeIs('client.orders') || request()->routeIs('client.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-3x3-gap"></i>
                    <span>Мои заказы</span>
                </a>
                <a href="{{ route('client.favorites') }}"
                   class="sidebar-link {{ request()->routeIs('client.favorites') ? 'active' : '' }}">
                    <i class="bi bi-heart"></i>
                    <span>Избранное</span>
                </a>
                <a href="{{ route('client.reviews') }}"
                   class="sidebar-link {{ request()->routeIs('client.reviews') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-text"></i>
                    <span>Мои отзывы</span>
                </a>
                <a href="{{ route('client.settings') }}"
                   class="sidebar-link {{ request()->routeIs('client.settings') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i>
                    <span>Настройки</span>
                </a>
            </nav>

            {{-- Виджет "Мы рядом" --}}
            <div class="sidebar-widget">
                <h6 class="fw-bold mb-1">Мы рядом</h6>
                <p class="text-muted-cine small mb-2">Поможем с любой деталью съёмки.</p>
                <a href="#" class="text-amber small text-decoration-none fw-semibold">
                    Написать нам <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
        </aside>

        {{-- Основной контент --}}
        <main class="dashboard-main">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/cineflow.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
