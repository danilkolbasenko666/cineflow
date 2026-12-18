<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Author Studio — CineFlow')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/cineflow.css') }}?v={{ time() }}" rel="stylesheet">
    <link href="{{ asset('css/dashboard.css') }}?v={{ time() }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="dashboard-body">

<div class="dashboard-wrapper">
    {{-- Sidebar --}}
    <aside class="dashboard-sidebar">
        {{-- Логотип в сайдбаре --}}
        <div class="sidebar-logo">
            <a href="{{ route('home') }}" class="text-decoration-none">
                <span class="sidebar-logo-text">CineFlow</span>
                <span class="sidebar-logo-sub">AUTHOR STUDIO</span>
            </a>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('author.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('author.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i>
                <span>Обзор</span>
            </a>
            <a href="{{ route('author.bookings') }}"
               class="sidebar-link {{ request()->routeIs('author.bookings') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i>
                <span>Заявки</span>
            </a>
            <a href="{{ route('author.portfolio') }}"
               class="sidebar-link {{ request()->routeIs('author.portfolio') ? 'active' : '' }}">
                <i class="bi bi-image"></i>
                <span>Портфолио</span>
            </a>
            <a href="{{ route('author.services') }}"
               class="sidebar-link {{ request()->routeIs('author.services') ? 'active' : '' }}">
                <i class="bi bi-briefcase"></i>
                <span>Мои услуги</span>
            </a>
            <a href="{{ route('author.calendar') }}"
               class="sidebar-link {{ request()->routeIs('author.calendar') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i>
                <span>Календарь</span>
            </a>
            <a href="{{ route('author.finances') }}"
               class="sidebar-link {{ request()->routeIs('author.finances') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i>
                <span>Финансы</span>
            </a>
            <a href="{{ route('author.settings') }}"
               class="sidebar-link {{ request()->routeIs('author.settings') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Настройки</span>
            </a>
        </nav>

        {{-- Автор  --}}
        <div class="sidebar-author">
            <img src="{{ auth()->user()->avatar ? asset('image/' . auth()->user()->avatar) : 'https://i.pravatar.cc/80?u=' . auth()->id() }}"
                 alt="{{ auth()->user()->name }}"
                 class="rounded-circle" width="40" height="40" style="object-fit: cover;">
            <div>
                <div class="fw-semibold text-white">{{ auth()->user()->name }}</div>
                <a href="{{ route('authors.show', auth()->id()) }}" target="_blank"
                   class="text-amber small text-decoration-none">
                    Профиль автора <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
        </div>
    </aside>

    {{-- Основной контент --}}
    <main class="dashboard-main">
        {{-- кнопка "Открыть профиль" --}}
        <div class="dashboard-topright">
            <a href="{{ route('authors.show', auth()->id()) }}"
               class="btn-open-profile"
               target="_blank">
                Открыть профиль <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/cineflow.js') }}?v={{ time() }}" defer></script>
<script src="{{ asset('js/author.js') }}?v={{ time() }}" defer></script>
@stack('scripts')
</body>
</html>