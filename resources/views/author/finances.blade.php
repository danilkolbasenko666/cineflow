@extends('layouts.author')

@section('title', 'Финансы — Author Studio')

@section('content')

<div class="page-header">
    <h1 class="page-title">Финансы</h1>
    <p class="page-subtitle">История выплат и аналитика дохода.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-label">Всего заработано</div>
            <div class="metric-value">{{ number_format($totalIncome, 0, ',', ' ') }} ₽</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-label">Комиссия платформы</div>
            <div class="metric-value">{{ number_format($commission, 0, ',', ' ') }} ₽</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="metric-card">
            <div class="metric-label">Чистый доход</div>
            <div class="metric-value text-amber">{{ number_format($netIncome, 0, ',', ' ') }} ₽</div>
        </div>
    </div>
</div>

<div class="cine-card p-4" style="background:#fff;">
    <h5 class="fw-bold mb-3">История завершённых съёмок</h5>
    @if($bookings->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Дата</th>
                    <th>Клиент</th>
                    <th>Услуга</th>
                    <th>Сумма</th>
                    <th>Комиссия</th>
                    <th>Выплата</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->booking_date->format('j F Y') }}</td>
                        <td>{{ $booking->client->name }}</td>
                        <td>{{ $booking->service->title }}</td>
                        <td>{{ number_format((float)$booking->total_price, 0, ',', ' ') }} ₽</td>
                        <td class="text-muted-cine">{{ number_format((float)$booking->total_price * 0.1, 0, ',', ' ') }} ₽</td>
                        <td class="fw-bold">{{ number_format((float)$booking->total_price * 0.9, 0, ',', ' ') }} ₽</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p class="text-muted-cine mb-0">Пока нет завершённых съёмок.</p>
    @endif
</div>

@endsection