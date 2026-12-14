@extends('layouts.author')

@section('title', 'Календарь — Author Studio')

@section('content')

<div class="page-header">
    <h1 class="page-title">Календарь занятости</h1>
    <p class="page-subtitle">Отмечайте рабочие дни и просматривайте бронирования.</p>
</div>

<div class="cine-card p-4" style="background:#fff; max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">{{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</h5>
        <div>
            <a href="{{ route('author.calendar', ['month' => \Carbon\Carbon::parse($month)->subMonth()->format('Y-m')]) }}"
               class="btn btn-sm btn-link text-muted-cine"><i class="bi bi-chevron-left"></i></a>
            <a href="{{ route('author.calendar', ['month' => \Carbon\Carbon::parse($month)->addMonth()->format('Y-m')]) }}"
               class="btn btn-sm btn-link text-muted-cine"><i class="bi bi-chevron-right"></i></a>
        </div>
    </div>

    <div class="calendar-grid">
        @foreach(['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'] as $day)
            <div class="calendar-day-header">{{ $day }}</div>
        @endforeach

        @php
            $firstDay = \Carbon\Carbon::parse($month . '-01');
            $startOffset = ($firstDay->dayOfWeek + 6) % 7;
            $lastDay = $firstDay->copy()->endOfMonth();
        @endphp

        @for($i = 0; $i < $startOffset; $i++)
            <div></div>
        @endfor

        @for($d = 1; $d <= $lastDay->day; $d++)
            @php
                $date = $firstDay->copy()->addDays($d - 1);
                $dateStr = $date->toDateString();
                $hasBooking = $bookings->has($dateStr);
                $isPast = $date->isPast();
                $cls = 'calendar-day';
                if ($hasBooking) $cls .= ' booked';
                elseif ($isPast) $cls .= ' busy';
                else $cls .= ' free';
            @endphp
            <div class="{{ $cls }}" title="{{ $hasBooking ? $bookings[$dateStr]->count() . ' броней' : '' }}">
                {{ $d }}
            </div>
        @endfor
    </div>

    <div class="d-flex gap-3 mt-3 small text-muted-cine">
        <span><span class="calendar-dot free"></span> Свободно</span>
        <span><span class="calendar-dot busy"></span> Занято</span>
        <span><span class="calendar-dot booked"></span> Заказ</span>
    </div>
</div>

@endsection