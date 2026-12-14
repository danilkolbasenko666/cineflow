@extends('layouts.dashboard')

@section('title', 'Мои заказы — CineFlow')

@section('content')

{{-- Заголовок --}}
<div class="page-header">
    <div class="page-meta">ДЕМО-ДАННЫЕ · ИЮНЬ 2026</div>
    <h1 class="page-title">Ваши истории, {{ explode(' ', auth()->user()->name)[0] }}</h1>
    <p class="page-subtitle">Всё о ваших съёмках — в одном месте.</p>
</div>

{{-- Мои заказы --}}
<section class="dashboard-section">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Мои заказы</h2>
        <a href="#" class="text-muted-cine text-decoration-none small">
            Показать все {{ $counts['all'] }} заказа <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    {{-- Табы статусов (pill-кнопки) --}}
    <div class="status-tabs">
        <a href="{{ route('client.orders') }}"
           class="status-tab {{ !$status || $status === 'all' ? 'active' : '' }}">
            Все {{ $counts['all'] }}
        </a>
        <a href="{{ route('client.orders', ['status' => 'pending']) }}"
           class="status-tab {{ $status === 'pending' ? 'active' : '' }}">
            Ожидает {{ $counts['pending'] }}
        </a>
        <a href="{{ route('client.orders', ['status' => 'confirmed']) }}"
           class="status-tab {{ $status === 'confirmed' ? 'active' : '' }}">
            Подтверждён {{ $counts['confirmed'] }}
        </a>
        <a href="{{ route('client.orders', ['status' => 'in_progress']) }}"
           class="status-tab {{ $status === 'in_progress' ? 'active' : '' }}">
            В работе {{ $counts['in_progress'] }}
        </a>
        <a href="{{ route('client.orders', ['status' => 'completed']) }}"
           class="status-tab {{ $status === 'completed' ? 'active' : '' }}">
            Готово {{ $counts['completed'] }}
        </a>
    </div>

    {{-- Сетка заказов (2 колонки) --}}
    @if($bookings->count() > 0)
        <div class="row g-3">
            @foreach($bookings as $booking)
                <div class="col-md-6">
                    <div class="order-card">
                        <div class="order-preview">
                            <img src="{{ $booking->author->portfolios->first()?->url ?? asset('image/portfolio/port-m.png') }}"
                                 alt="{{ $booking->service->title }}">
                        </div>
                        <div class="order-info">
                            <h5 class="order-title">{{ $booking->service->title }}</h5>
                            <div class="order-author">
                                {{ $booking->author->name }} · {{ $booking->service->type === 'mixed' ? 'Фото + видео' : ($booking->service->type === 'video' ? 'Видео' : 'Фото') }}
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="status-badge status-{{ $booking->status }}">
                                    {{ $booking->getStatusLabel() }}
                                </span>
                            </div>
                            <div class="order-meta">
                                {{ $booking->booking_date->format('j F') }} · {{ substr($booking->booking_time, 0, 5) }}–{{ date('H:i', strtotime($booking->booking_time . " +{$booking->service->duration_hours} hours")) }}
                                @if($booking->status === 'in_progress')
                                    <br>материалы до {{ $booking->booking_date->copy()->addDays(7)->format('d.m') }}
                                @endif
                            </div>
                        </div>
                        <div class="order-price">
                            {{ number_format((float)$booking->total_price, 0, ',', ' ') }} ₽
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-calendar-x fs-1 text-muted-cine d-block mb-3"></i>
            <p class="text-muted-cine">У вас пока нет заказов.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-amber">Найти автора</a>
        </div>
    @endif
</section>

{{-- Готовые материалы (всегда показываем, даже если пусто — с демо) --}}
<section class="dashboard-section">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="section-title mb-1">Готовые материалы</h2>
            <p class="text-muted-cine small mb-0">Свадебная история · 248 фото и фильм · доступны до 15 августа</p>
        </div>
        <button class="btn-download-all">
            <i class="bi bi-download"></i> Скачать всё
        </button>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="material-card">
                <img src="{{ asset('image/portfolio/port-v1.png') }}" alt="">
                <span class="material-badge">Фото · полная серия</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="material-card">
                <img src="{{ asset('image/portfolio/port-m3.png') }}" alt="">
                <span class="material-badge">Фильм · 04:32</span>
                <div class="material-play">
                    <i class="bi bi-play-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="material-card">
                <img src="{{ asset('image/portfolio/port-k.png') }}" alt="">
                <span class="material-badge">Фото · полная серия</span>
            </div>
        </div>
    </div>
</section>

{{-- Избранное --}}
<section class="dashboard-section">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Избранное</h2>
        <a href="{{ route('client.favorites') }}" class="btn-compare">
            Сравнить <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    @php $favorites = auth()->user()->favorites()->with('portfolios')->take(3)->get(); @endphp

    @if($favorites->count() > 0)
        <div class="row g-3">
            @foreach($favorites as $fav)
                <div class="col-md-4">
                    <div class="fav-card">
                        <div class="fav-card-media">
                            <img src="{{ $fav->portfolios->first()?->url ?? asset('image/portfolio/port-m.png') }}" alt="">
                        </div>
                        <div class="fav-card-body">
                            <div class="fav-card-author">
                                <img src="{{ asset('image/' . $fav->avatar) }}" alt="">
                                <div>
                                    <div class="fw-semibold">{{ $fav->name }}</div>
                                    <div class="text-muted-cine small">
                                        <i class="bi bi-star-fill text-amber"></i> {{ number_format($fav->reviews_avg_rating ?? 4.9, 1) }}
                                        · от {{ number_format((float)$fav->services->min('price'), 0, ',', ' ') }} ₽
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-4">
            <p class="text-muted-cine mb-0">В избранном пока пусто. <a href="{{ route('catalog.index') }}" class="text-amber text-decoration-none">Добавить автора</a></p>
        </div>
    @endif
</section>

@endsection