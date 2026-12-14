<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Бронирование — CineFlow')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/cineflow.css') }}" rel="stylesheet">
    <link href="{{ asset('css/booking.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="booking-body">

    {{-- Верхняя панель --}}
    <header class="booking-topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="text-decoration-none">
                <span class="booking-logo">CineFlow</span>
            </a>
            <span class="booking-topbar-title">БЕЗОПАСНОЕ БРОНИРОВАНИЕ</span>
            <a href="#" class="text-muted-cine text-decoration-none small">
                Нужна помощь? <i class="bi bi-arrow-up-right"></i>
            </a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/cineflow.js') }}" defer></script>
    @stack('scripts')
</body>
</html>