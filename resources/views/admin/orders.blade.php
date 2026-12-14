@extends('layouts.admin')

@section('title', 'Заказы — Control Room')
@section('page-title', 'Заказы')
@section('page-subtitle', 'Все бронирования платформы.')

@section('content')

<div class="admin-table-card">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="status" class="admin-form-control w-100">
                <option value="">Все статусы</option>
                @foreach(['pending','confirmed','in_progress','completed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ match($s) { 'pending'=>'Ожидает', 'confirmed'=>'Подтверждён', 'in_progress'=>'В работе', 'completed'=>'Готово', 'cancelled'=>'Отменён', default=>$s } }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-admin-amber w-100">Фильтр</button>
        </div>
    </form>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Номер</th>
                <th>Клиент</th>
                <th>Автор</th>
                <th>Услуга</th>
                <th>Дата</th>
                <th>Сумма</th>
                <th>Статус</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td class="text-amber fw-semibold">{{ $booking->booking_number ?? '#'.$booking->id }}</td>
                    <td>
                        <div class="admin-user-cell">
                            <img src="{{ $booking->client->avatar ? asset('image/' . $booking->client->avatar) : 'https://i.pravatar.cc/40?u=' . $booking->client->id }}" alt="">
                            <span>{{ $booking->client->name }}</span>
                        </div>
                    </td>
                    <td>{{ $booking->author->name }}</td>
                    <td class="text-muted-cine">{{ $booking->service->title }}</td>
                    <td class="text-muted-cine">{{ $booking->booking_date->format('j M Y') }}</td>
                    <td class="fw-bold">{{ number_format((float)$booking->total_price, 0, ',', ' ') }} ₽</td>
                    <td>
                        <span class="status-badge status-{{ $booking->status }}">{{ $booking->getStatusLabel() }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-3">{{ $bookings->links() }}</div>
</div>

@endsection