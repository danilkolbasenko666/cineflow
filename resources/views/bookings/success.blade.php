<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Бронирование подтверждено — CineFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/cineflow.css') }}" rel="stylesheet">
</head>
<body>

<div class="success-page">
    <div class="success-content">
        <div class="success-icon">
            <i class="bi bi-check"></i>
        </div>

        <h1 class="success-title">Твоя история<br>уже начинается.</h1>
        <p class="success-subtitle">
            Съёмка забронирована. {{ $booking->author->name }} уже получил твой бриф.<br>
            Все детали и будущие кадры — в личном кабинете.
        </p>

        <div class="success-card">
            <div class="success-number">{{ $booking->booking_number }}</div>
            <div class="success-service">{{ $booking->service->title }}</div>
            <div class="success-meta">
                {{ $booking->booking_date->format('j F Y') }} · {{ substr($booking->booking_time, 0, 5) }} · {{ $booking->location ?? 'Локация уточняется' }}
            </div>
        </div>

        <a href="#" class="btn btn-amber btn-lg d-inline-flex align-items-center gap-2">
            В личный кабинет <i class="bi bi-arrow-right"></i>
        </a>

        <div class="success-footer">
            Предоплата {{ number_format((float)$booking->prepayment, 0, ',', ' ') }} ₽ внесена ·
            Остаток {{ number_format((float)$booking->remaining, 0, ',', ' ') }} ₽ после съёмки
        </div>
    </div>
</div>

</body>
</html>