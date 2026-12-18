@extends('layouts.app')

@section('title', $author->name . ' — CineFlow')

@php
    // ===== МАППИНГ ФОНОВ ПО ID АВТОРА =====
    $heroMap = [
        1 => 'hero-m.png',    // Александр Морозов
        2 => 'hero-v.png',    // Мария Волкова
        3 => 'hero-k.png',    // Даниил Ким
        4 => 'hero-b.png',    // Анастасия Белова
        5 => 'hero-s.png',    // Артём Соколов
        6 => 'hero-lis.png',  // Елена Лис
    ];
    $heroFile = $heroMap[$author->id] ?? 'hero-m.png';
    $finalCover = asset('image/authors/' . $heroFile);

    // Аватар с fallback
    $avatarUrl = $author->avatar
        ? asset('image/' . $author->avatar)
        : 'https://i.pravatar.cc/140?u=' . $author->id;

    // Статус избранного
    $isFav = auth()->check()
        && auth()->user()->favorites()->where('author_id', $author->id)->exists();

    // Рейтинг: если отзывов нет — показываем 0.0
    $avgRating = $author->reviews_avg_rating ?? 0;
@endphp

@section('content')

{{-- ===== HERO-ОБЛОЖКА ===== --}}
<section class="cine-hero"
         style="min-height: 50vh; background-image: url('{{ $finalCover }}'); background-size: cover; background-position: center;">
</section>

<div class="container" style="margin-top: -80px; position: relative; z-index: 3;">

    {{-- ===== ШАПКА ПРОФИЛЯ ===== --}}
    <div class="row align-items-end mb-4">
        <div class="col-auto">
            <img src="{{ $avatarUrl }}"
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
            <p class="text-muted-cine mt-3 mb-0" style="max-width: 600px;">{{ $author->bio }}</p>
        </div>
        <div class="col-auto text-end">
            {{-- Сердечко "В избранное" --}}
            <button class="btn-favorite {{ $isFav ? 'active' : '' }}"
                    style="position: static; background: rgba(255,255,255,0.08);"
                    title="В избранное"
                    data-author-id="{{ $author->id }}">
                <i class="bi {{ $isFav ? 'bi-heart-fill' : 'bi-heart' }}"></i>
            </button>
        </div>
    </div>

    {{-- ===== РЕЙТИНГ (справа, над табами) ===== --}}
    <div class="row mb-4">
        <div class="col-md-9"></div>
        <div class="col-md-3 text-end">
            <div class="text-amber" style="font-size: 2.5rem; font-weight: 700; line-height: 1; font-family: 'Space Grotesk', sans-serif;">
                <i class="bi bi-star-fill"></i> {{ number_format($avgRating, 1) }}
            </div>
            <div class="text-muted-cine small mt-2">
                {{ $author->completed_count ?? 0 }} съёмок · {{ $author->reviews_count ?? 0 }} отзывов
            </div>
        </div>
    </div>

    {{-- ===== ТАБЫ + КНОПКА ЗАБРОНИРОВАТЬ ===== --}}
    <div class="author-tabs-wrapper">
        <nav class="author-tabs">
            <a href="#portfolio" class="author-tab active">Портфолио</a>
            <a href="#services" class="author-tab">Услуги</a>
            <a href="#reviews" class="author-tab">Отзывы</a>
            <a href="#about" class="author-tab">О себе</a>
            <a href="#schedule" class="author-tab">Расписание</a>
        </nav>
        <a href="{{ route('bookings.create', ['author' => $author, 'service_id' => $author->services->first()?->id]) }}"
           class="btn-book">
            Забронировать <i class="bi bi-arrow-up-right"></i>
        </a>
    </div>

    {{-- ===== ПОРТФОЛИО — MASONRY ===== --}}
    <section id="portfolio" class="mb-5">
        <h2 class="display-title mb-3">Истории в кадре</h2>

        {{-- Фильтры галереи --}}
        <div class="d-flex gap-2 mb-4 flex-wrap">
            <button class="cine-chip active" data-filter="all">Все работы</button>
            @foreach($authorCategories as $cat)
                <button class="cine-chip" data-filter="cat-{{ $cat->id }}">{{ $cat->name }}</button>
            @endforeach
        </div>

        {{-- Masonry-сетка --}}
        <div class="portfolio-masonry">
            @forelse($author->portfolios as $item)
                <div class="portfolio-item" data-category="cat-{{ $item->category_id }}">
                    @if($item->media_type === 'video_embed')
                        <div class="ratio ratio-16x9 h-100">
                            <iframe src="{{ $item->file_path }}" title="{{ $item->title }}"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen loading="lazy"></iframe>
                        </div>
                    @elseif($item->media_type === 'video')
                        <video src="{{ $item->url }}" preload="metadata"
                               poster="{{ asset('image/portfolio/port-m.png') }}"></video>
                        <div class="portfolio-play">
                            <i class="bi bi-play-fill"></i> {{ $item->formatted_duration }}
                        </div>
                    @else
                        {{-- photo / image --}}
                        <img src="{{ $item->url }}" alt="{{ $item->title }}" loading="lazy">
                    @endif
                </div>
            @empty
                <div class="portfolio-item portfolio-large d-flex align-items-center justify-content-center"
                     style="background: var(--cine-card); border: 1px dashed rgba(255,255,255,0.15);">
                    <div class="text-center text-muted-cine">
                        <i class="bi bi-image fs-1 d-block mb-2"></i>
                        Пока нет работ в портфолио
                    </div>
                </div>
            @endforelse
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
                    <a href="{{ route('bookings.create', ['author' => $author, 'service_id' => $author->services->first()?->id]) }}"
                       class="date-chip text-decoration-none">{{ $date->format('j F') }}</a>
                @endforeach
            </div>
        </div>
    </section>

</div>

@endsection

@push('scripts')
<script>
    // Подсветка активного таба при клике
    document.querySelectorAll('.author-tab').forEach(tab => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.author-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>
@endpush