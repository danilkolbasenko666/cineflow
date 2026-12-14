@extends('layouts.admin')

@section('title', 'Обзор — Control Room')
@section('page-title', 'Всё под контролем')
@section('page-subtitle', 'Пульс платформы и новые визуальные истории.')

@section('content')

{{-- Метрики --}}
<div class="admin-metrics">
    <div class="metric-box">
        <div class="metric-box-label">Оборот</div>
        <div class="metric-box-value">{{ number_format($metrics['revenue'], 0, ',', ' ') }} ₽</div>
        <div class="metric-box-trend">За всё время</div>
    </div>
    <div class="metric-box">
        <div class="metric-box-label">Комиссия</div>
        <div class="metric-box-value">{{ number_format($metrics['commission'], 0, ',', ' ') }} ₽</div>
        <div class="metric-box-trend">10% от оборота</div>
    </div>
    <div class="metric-box">
        <div class="metric-box-label">Заказы</div>
        <div class="metric-box-value">{{ $metrics['orders'] }}</div>
        <div class="metric-box-trend">Всего бронирований</div>
    </div>
    <div class="metric-box">
        <div class="metric-box-label">Активные авторы</div>
        <div class="metric-box-value">{{ $metrics['active_authors'] }}</div>
        <div class="metric-box-trend">{{ $metrics['pending_authors'] }} на модерации</div>
    </div>
</div>

{{-- Вторая строка метрик --}}
<div class="admin-metrics" style="margin-top: 1rem;">
    <div class="metric-box">
        <div class="metric-box-label">Пользователи</div>
        <div class="metric-box-value">{{ $metrics['users'] }}</div>
    </div>
    <div class="metric-box">
        <div class="metric-box-label">Отзывы</div>
        <div class="metric-box-value">{{ $metrics['reviews'] }}</div>
    </div>
    <div class="metric-box">
        <div class="metric-box-label">Категории</div>
        <div class="metric-box-value">{{ $metrics['categories'] }}</div>
    </div>
    <div class="metric-box">
        <div class="metric-box-label">Комиссия студии</div>
        <div class="metric-box-value">{{ config('app.commission', 10) }}%</div>
    </div>
</div>

{{-- Модерация авторов --}}
<div class="admin-table-card" style="margin-top: 2rem;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-1">Модерация авторов</h5>
            <div class="subtitle mb-0">{{ $metrics['pending_authors'] }} новых заявок</div>
        </div>
        <a href="{{ route('admin.moderation') }}" class="btn-admin-amber">Все заявки →</a>
    </div>

    @if($pendingAuthors->count() > 0)
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Автор</th>
                    <th>Услуг</th>
                    <th>Работ</th>
                    <th>Дата</th>
                    <th>Решение</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingAuthors as $author)
                    <tr>
                        <td>
                            <div class="admin-user-cell">
                                <img src="{{ $author->avatar ? asset('image/' . $author->avatar) : 'https://i.pravatar.cc/80?u=' . $author->id }}" alt="">
                                <div>
                                    <div class="fw-semibold">{{ $author->name }}</div>
                                    <div class="text-muted-cine small">{{ $author->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $author->services->count() }}</td>
                        <td>{{ $author->portfolios->count() }}</td>
                        <td class="text-muted-cine">{{ $author->created_at->format('j M Y') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('admin.authors.verify', $author) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn-admin-amber">Одобрить</button>
                                </form>
                                <form action="{{ route('admin.authors.reject', $author) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn-admin-ghost">Отклонить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="text-center py-4 text-muted-cine">
            <i class="bi bi-shield-check fs-1 d-block mb-2"></i>
            Все авторы проверены
        </div>
    @endif
</div>

{{-- Последние заказы --}}
@php
    $recentBookings = \App\Models\Booking::with(['client', 'author', 'service'])
        ->orderByDesc('created_at')
        ->take(5)
        ->get();
@endphp

<div class="admin-table-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-1">Последние заказы</h5>
            <div class="subtitle mb-0">5 последних бронирований</div>
        </div>
        <a href="{{ route('admin.orders') }}" class="btn-admin-ghost">Все заказы →</a>
    </div>

    @if($recentBookings->count() > 0)
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Номер</th>
                    <th>Клиент</th>
                    <th>Автор</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentBookings as $booking)
                    <tr>
                        <td class="text-amber fw-semibold">{{ $booking->booking_number ?? '#'.$booking->id }}</td>
                        <td>{{ $booking->client->name }}</td>
                        <td>{{ $booking->author->name }}</td>
                        <td class="fw-bold">{{ number_format((float)$booking->total_price, 0, ',', ' ') }} ₽</td>
                        <td>
                            <span class="status-badge status-{{ $booking->status }}">{{ $booking->getStatusLabel() }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="text-center py-4 text-muted-cine">
            Заказов пока нет
        </div>
    @endif
</div>

@endsection