@extends('layouts.author')

@section('title', 'Обзор — Author Studio')

@section('content')

<div class="page-header">
    <h1 class="page-title">Ваш следующий кадр</h1>
    <p class="page-subtitle">Доброе утро, {{ ucfirst(explode(' ', auth()->user()->name)[0]) }}. Вдохновение уже рядом.</p>
    <div class="page-meta">ДЕМО-ДАННЫЕ · {{ now()->translatedFormat('F Y') }}</div>
</div>

{{-- Метрики --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-label">Просмотры</div>
            <div class="metric-value">{{ number_format($metrics['views'], 0, ',', ' ') }}</div>
            <div class="metric-trend up"><i class="bi bi-arrow-up"></i> 18% к {{ now()->subMonth()->format('F') }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-label">Заказы</div>
            <div class="metric-value">{{ $metrics['orders'] }}</div>
            <div class="metric-trend">{{ $activeBookings->count() }} предстоящих</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-label">Доход</div>
            <div class="metric-value">{{ number_format($metrics['income'], 0, ',', ' ') }} ₽</div>
            <div class="metric-trend">После комиссии</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card">
            <div class="metric-label">Комиссия</div>
            <div class="metric-value">{{ $metrics['commission'] }}%</div>
            <div class="metric-trend">{{ number_format($metrics['commission_amount'], 0, ',', ' ') }} ₽ за {{ now()->format('F') }}</div>
        </div>
    </div>
</div>

{{-- Входящие заявки --}}
<section class="dashboard-section">
    <div class="d-flex align-items-center gap-2 mb-3">
        <h2 class="section-title mb-0">Входящие заявки</h2>
        @if($pendingBookings->count() > 0)
            <span class="pending-badge">{{ str_pad($pendingBookings->count(), 2, '0', STR_PAD_LEFT) }}</span>
        @endif
    </div>

    @if($pendingBookings->count() > 0)
        <div class="bookings-table">
            @foreach($pendingBookings as $booking)
                <div class="booking-row">
                    <div class="booking-client">
                        <img src="{{ $booking->client->avatar ? asset('image/' . $booking->client->avatar) : 'https://i.pravatar.cc/80?u=' . $booking->client->id }}"
                             alt="{{ $booking->client->name }}" class="rounded-circle" width="44" height="44">
                        <div>
                            <div class="fw-semibold">{{ $booking->client->name }}</div>
                            <div class="text-muted-cine small">
                                {{ $booking->service->title }} · {{ $booking->booking_date->format('j F') }}, {{ substr($booking->booking_time, 0, 5) }}
                            </div>
                        </div>
                    </div>
                    <div class="booking-price">{{ number_format((float)$booking->total_price, 0, ',', ' ') }} ₽</div>
                    <div class="booking-actions">
                        <form action="{{ route('author.bookings.confirm', $booking) }}" method="POST">
                            @csrf
                            <button type="submit" class="booking-action-btn btn-confirm">
                                Подтвердить
                            </button>
                        </form>
                        <form action="{{ route('author.bookings.cancel', $booking) }}" method="POST"
                            onsubmit="return confirm('Отклонить заявку?')">
                            @csrf
                            <button type="submit" class="booking-action-btn btn-reject">
                                Отклонить
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5 text-muted-cine">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            Нет новых заявок
        </div>
    @endif
</section>

{{-- Портфолио + Календарь --}}
<div class="row g-4">
    <div class="col-lg-7">
        <h2 class="section-title mb-3">Портфолио</h2>
        <div class="upload-zone" id="uploadZone">
            <i class="bi bi-cloud-upload"></i>
            <div class="fw-bold mt-2">Перетащите фото и видео сюда</div>
            <div class="text-muted-cine small mt-1">JPG, PNG, MP4 · до 2 ГБ · автосжатие</div>
            <button class="btn btn-dark mt-3" onclick="document.getElementById('fileInput').click()">
                Выбрать материалы
            </button>
            <input type="file" id="fileInput" multiple accept="image/*,video/*" style="display:none;">
        </div>
    </div>

    <div class="col-lg-5">
        <div class="cine-card p-4" style="background:#fff;">
            <h5 class="fw-bold mb-3">{{ now()->format('F Y') }}</h5>
            <div class="mini-calendar" id="miniCalendar"></div>
            <div class="d-flex gap-3 mt-3 small text-muted-cine">
                <span><span class="calendar-dot free"></span> Свободно</span>
                <span><span class="calendar-dot busy"></span> Занято</span>
                <span><span class="calendar-dot booked"></span> Заказ</span>
            </div>
        </div>
    </div>
</div>

{{-- Мои услуги --}}
<section class="dashboard-section mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">Мои услуги</h2>
        <a href="{{ route('author.services') }}" class="btn btn-amber btn-sm">+ Новый пакет</a>
    </div>

    <div class="row g-3">
        @foreach(auth()->user()->services->take(3) as $service)
            <div class="col-md-4">
                <div class="cine-card p-4" style="background:#fff;">
                    <h5 class="fw-bold">{{ $service->title }}</h5>
                    <div class="text-muted-cine small mb-2">{{ $service->duration_hours }} час · {{ $service->description }}</div>
                    <div class="fs-5 fw-bold mb-2">{{ $service->formatted_price }}</div>
                    <div class="d-flex gap-2 small text-muted-cine">
                        <a href="{{ route('author.services') }}" class="text-decoration-none">Изменить</a>
                        <span>·</span>
                        <a href="#" class="text-decoration-none">Удалить</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

@endsection