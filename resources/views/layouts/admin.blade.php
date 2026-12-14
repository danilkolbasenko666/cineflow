<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Control Room — CineFlow')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/cineflow.css') }}?v={{ time() }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}?v={{ time() }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="admin-body">

    <div class="admin-wrapper">
        {{-- Sidebar --}}
        <aside class="admin-sidebar">
            <div class="admin-logo">
                <span class="fw-bold fs-4">CineFlow</span>
                <span class="text-muted-cine small d-block">CONTROL ROOM</span>
            </div>

            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-3x3-gap"></i><span>Обзор</span>
                </a>
                <a href="{{ route('admin.moderation') }}" class="admin-link {{ request()->routeIs('admin.moderation') ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i><span>Модерация</span>
                    @php $pending = \App\Models\User::where('role','author')->where('is_verified',false)->count(); @endphp
                    @if($pending > 0)
                        <span class="admin-badge">{{ $pending }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.users') }}" class="admin-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <i class="bi bi-people"></i><span>Пользователи</span>
                </a>
                <a href="{{ route('admin.orders') }}" class="admin-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                    <i class="bi bi-briefcase"></i><span>Заказы</span>
                </a>
                <a href="{{ route('admin.reviews') }}" class="admin-link {{ request()->routeIs('admin.reviews') ? 'active' : '' }}">
                    <i class="bi bi-chat-left-text"></i><span>Отзывы</span>
                </a>
                <a href="{{ route('admin.categories') }}" class="admin-link {{ request()->routeIs('admin.categories') ? 'active' : '' }}">
                    <i class="bi bi-tag"></i><span>Категории</span>
                </a>
                <a href="{{ route('admin.settings') }}" class="admin-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i><span>Настройки</span>
                </a>
            </nav>

            <div class="admin-status">
                <span class="status-dot"></span>
                <span class="text-muted-cine small">Система работает</span>
                <div class="text-muted-cine" style="font-size:0.7rem;">Обновлено только что</div>
            </div>
        </aside>

        {{-- Основной контент --}}
        <main class="admin-main">
            {{-- Topbar --}}
            <div class="admin-topbar">
                <h1 class="admin-page-title">@yield('page-title', 'Всё под контролем')</h1>
                <p class="admin-page-subtitle">@yield('page-subtitle', 'Пульс платформы и новые визуальные истории.')</p>

                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-admin-outline dropdown-toggle" data-bs-toggle="dropdown">
                            {{ now()->translatedFormat('F Y') }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @for($i = 0; $i < 6; $i++)
                                <li>
                                    <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['month' => now()->subMonths($i)->format('Y-m')]) }}">
                                        {{ now()->subMonths($i)->translatedFormat('F Y') }}
                                    </a>
                                </li>
                            @endfor
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-admin-outline dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                            <img src="{{ auth()->user()->avatar ? asset('image/' . auth()->user()->avatar) : 'https://i.pravatar.cc/32?u=' . auth()->id() }}"
                                 class="rounded-circle" width="28" height="28" style="object-fit:cover;">
                            {{ auth()->user()->name }}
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
    @stack('scripts')
</body>
</html>