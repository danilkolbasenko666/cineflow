@extends('layouts.author')

@section('title', 'Заявки — Author Studio')

@section('content')

<div class="page-header">
    <h1 class="page-title">Заявки</h1>
    <p class="page-subtitle">Все входящие бронирования от клиентов.</p>
    <div class="page-meta">ДЕМО-ДАННЫЕ · {{ now()->translatedFormat('F Y') }}</div>
</div>

{{-- Фильтры статусов --}}
<div class="status-tabs">
    <a href="{{ route('author.bookings') }}"
       class="status-tab {{ !$status ? 'active' : '' }}">Все</a>
    <a href="{{ route('author.bookings', ['status' => 'pending']) }}"
       class="status-tab {{ $status === 'pending' ? 'active' : '' }}">Ожидают</a>
    <a href="{{ route('author.bookings', ['status' => 'confirmed']) }}"
       class="status-tab {{ $status === 'confirmed' ? 'active' : '' }}">Подтверждены</a>
    <a href="{{ route('author.bookings', ['status' => 'in_progress']) }}"
       class="status-tab {{ $status === 'in_progress' ? 'active' : '' }}">В работе</a>
    <a href="{{ route('author.bookings', ['status' => 'completed']) }}"
       class="status-tab {{ $status === 'completed' ? 'active' : '' }}">Готово</a>
    <a href="{{ route('author.bookings', ['status' => 'cancelled']) }}"
       class="status-tab {{ $status === 'cancelled' ? 'active' : '' }}">Отменены</a>
</div>

@if($bookings->count() > 0)
    <div class="bookings-table">
        @foreach($bookings as $booking)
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
                    @if($booking->status === 'pending')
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
                    @else
                        <span class="status-badge status-{{ $booking->status }}">
                            {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                        </span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5 text-muted-cine">
        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
        Заявок нет
    </div>
@endif

@endsection