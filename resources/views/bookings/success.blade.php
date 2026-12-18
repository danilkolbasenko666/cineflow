@extends('layouts.app')

@section('title', 'Бронирование оформлено — CineFlow')

@php
    $authorFirstName = \Illuminate\Support\Str::before($booking->author->name, ' ');
    $city = $booking->author->city ?? 'Москва';
    $time = substr($booking->booking_time, 0, 5); // "19:00:00" → "19:00"
    $dateRu = \Illuminate\Support\Carbon::parse($booking->booking_date)->translatedFormat('j F Y');
@endphp

@section('content')

<div class="success-page">
    {{-- Логотип в левом верхнем углу --}}
    <a href="{{ route('home') }}" class="success-logo">CineFlow</a>

    <div class="success-content">

        <div class="success-icon">
            <i class="bi bi-check-lg"></i>
        </div>

        <h1 class="success-title">Твоя история<br>уже начинается.</h1>

        <p class="success-subtitle">
            Съёмка забронирована. {{ $authorFirstName }} уже получил твой бриф.<br>
            Все детали и будущие кадры — в личном кабинете.
        </p>

        {{-- Карточка в стиле киноплёнки --}}
        <div class="success-card">
            <div class="success-number">{{ str_replace('-', '—', $booking->booking_number) }}</div>
            <div class="success-service">{{ $booking->service->title ?? 'Съёмка' }}</div>
            <div class="success-meta">
                {{ $dateRu }} · {{ $time }} · {{ $city }}
            </div>
        </div>

        {{-- Одна кнопка --}}
        <a href="{{ route('client.orders') }}" class="btn btn-amber btn-lg d-inline-flex align-items-center gap-2">
            В личный кабинет <i class="bi bi-arrow-right"></i>
        </a>

        {{-- Строка про предоплату --}}
        <p class="success-footer">
            Предоплата {{ number_format((float)$booking->prepayment, 0, ',', ' ') }} ₽ внесена ·
            Остаток {{ number_format((float)$booking->remaining, 0, ',', ' ') }} ₽ после съёмки
        </p>
    </div>
</div>

@endsection