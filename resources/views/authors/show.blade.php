@extends('layouts.app')

@section('title', $author->name . ' — CineFlow')

@php
    // Обложка профиля по первой букве фамилии (hero-m.png, hero-v.png и т.д.)
    $coverLetter = mb_strtolower(mb_substr($author->name, 0, 1));
    $coverPath = 'image/authors/hero-' . $coverLetter . '.png';
@endphp

@section('content')

{{-- ===== HERO-ОБЛОЖКА ===== --}}
<section class="cine-hero" style="min-height: 50vh; background-image: url('{{ asset($coverPath) }}');">
    <div class="container position-relative" style="z-index: 2;">
        <div class="d-flex justify-content-end">
            <span class="badge-duration">
                <i class="bi bi-play-fill"></i> СМОТРЕТЬ SHOWREEL 00:24
            </span>
        </div>
    </div>
</section>

<div class="container" style="margin-top: -80px; position: relative; z-index: 3;">

    {{-- ===== ШАПКА ПРОФИЛЯ ===== --}}
    <div class="row align-items-end mb-4">
        <div class="col-auto">
            <img src="{{ asset('image/' . $author->avatar) }}"
                 alt="{{ $author->name }}"
                 class="rounded-circle border border-3 border-secondary"
                 width="140" height="140"
                 style="object-fit: cover;">
        </div>
        <div class="col">
            <h1 class="display-title mb-1">{{ $author->name }}</h1>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                @if($author->is_verified)
                    <span class="badge-verified">
                        <i class="bi bi-check-circle-fill"></i> Проверен CineFlow
                    </span>
                @endif
                <span class="text-muted-cine">{{ $author->city }} · Фотограф и видеограф</span>
            </div>
        </div>
    </div>

    {{-- ===== ОПИСАНИЕ + РЕЙТИНГ ===== --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <p class="text-muted-cine">{{ $author->bio }}</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="text-amber fs-2 fw-bold">
                <i class="bi bi-star-fill"></i> {{ number_format($author->reviews_avg_rating ?? 0, 1) }}
            </div>
            <div class="text-muted-cine small">
                {{ $author->completed_count ?? 0 }} съёмок · {{ $author->reviews_count ?? 0 }} отзывов
            </div>
        </div>
    </div>

    {{-- ===== ТАБЫ ===== --}}
    <div class="d-flex justify-content-between align-items-center border-bottom mb-4">
        <ul class="nav cine-tabs">
            <li class="nav-item"><a class="nav-link active" href="#portfolio">Портфолио</a></li>
            <li class="nav-item"><a class="nav-link" href="#services">Услуги</a></li>
            <li class="nav-item"><a class="nav-link" href="#schedule">Расписание</a></li>
        </ul>
        <a href="#services" class="btn btn-amber">
            Забронировать <i class="bi bi-arrow-up-right"></i>
        </a>
    </div>

    {{-- ===== ПОРТФОЛИО ===== --}}
    <section id="portfolio" class="mb-5">
        <h2 class="display-title mb-3">Истории в кадре</h2>

        {{-- Фильтры галереи --}}
        <div class="d-flex gap-2 mb-4 flex-wrap">
            <button class="cine-chip active" data-filter="all">Все работы</button>
            @foreach($authorCategories as $cat)
                <button class="cine-chip" data-filter="cat-{{ $cat->id }}">{{ $cat->name }}</button>
            @endforeach
        </div>

        {{-- Masonry-сетка с поддержкой фото/видео/iframe --}}
        <div class="portfolio-grid">
            @foreach($author->portfolios as $item)
                <div class="portfolio-grid-item" data-category="cat-{{ $item->category_id }}">
                    <div class="position-relative">
                        @if($item->media_type === 'video_embed')
                            {{-- YouTube/Vimeo --}}
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $item->file_path }}"
                                        title="{{ $item->title }}"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen loading="lazy"></iframe>
                            </div>
                            <span class="badge-duration">
                                <i class="bi bi-play-fill"></i>
                                {{ $item->formatted_duration }}
                            </span>
                        @elseif($item->media_type === 'video')
                            {{-- Локальное mp4 --}}
                            <video src="{{ $item->url }}"
                                   controls
                                   preload="metadata"
                                   poster="{{ asset('image/portfolio/port-m.png') }}"
                                   style="width: 100%; display: block;"></video>
                            <span class="badge-duration">
                                <i class="bi bi-play-fill"></i>
                                {{ $item->formatted_duration }}
                            </span>
                        @else
                            {{-- Фото --}}
                            <img src="{{ $item->url }}"
                                 alt="{{ $item->title }}"
                                 loading="lazy">
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===== УСЛУГИ ===== --}}
    <section id="services" class="mb-5">
        <h2 class="display-title mb-4">Твоя история — в своём формате</h2>

        <div class="row g-4">
            @foreach($author->services as $service)
                <div class="col-md-4">
                    <div class="cine-card h-100 p-4 d-flex flex-column {{ $service->is_popular ? 'border-popular' : '' }}">
                        <span class="service-badge {{ $service->is_popular ? 'text-amber' : 'text-muted-cine' }}">
                            {{ $service->is_popular ? 'ВЫБОР КЛИЕНТОВ' : 'АВТОРСКИЙ ПАКЕТ' }}
                        </span>

                        <h5 class="fw-bold">{{ $service->title }}</h5>
                        <p class="text-muted-cine small flex-grow-1">{{ $service->description }}</p>

                        <div class="fs-4 fw-bold mb-3">{{ $service->formatted_price }}</div>

                        <a href="{{ route('bookings.create', ['author' => $author, 'service_id' => $service->id]) }}" 
                        class="btn {{ $service->is_popular ? 'btn-amber' : 'btn-outline-light' }} w-100">
                            Забронировать <i class="bi bi-arrow-up-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===== СВОБОДНЫЕ ДАТЫ ===== --}}
    <section id="schedule" class="mb-5">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h2 class="display-title mb-0">Ближайшие свободные даты</h2>
            <div class="d-flex gap-2 flex-wrap">
                @foreach($freeDates as $date)
                    <a href="#" class="date-chip text-decoration-none">{{ $date->format('j F') }}</a>
                @endforeach
            </div>
        </div>
    </section>

</div>

@endsection