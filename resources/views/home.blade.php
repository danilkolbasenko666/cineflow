@extends('layouts.app')

@section('title', 'CineFlow — Найди свой визуальный стиль')

@section('content')

{{-- ============================================================
     СЕКЦИЯ 1: HERO С КАРУСЕЛЬЮ
     ============================================================ --}}
<section class="hero-carousel">
    {{-- Слайды --}}
    <div class="hero-slide active" style="background-image: url('{{ asset('image/hero.png') }}');"></div>
    <div class="hero-slide" style="background-image: url('{{ asset('image/portfolio/port-v.png') }}');"></div>
    <div class="hero-slide" style="background-image: url('{{ asset('image/portfolio/port-k.png') }}');"></div>

    {{-- Контент поверх карусели --}}
    <div class="hero-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <span class="section-eyebrow">Бутик визуальных авторов</span>
                    <h1 class="display-title mb-3" style="font-size: clamp(2.5rem, 6vw, 4.5rem); line-height: 1.1;">
                        Найди свой<br>визуальный стиль
                    </h1>
                    <p class="text-muted-cine mb-4" style="font-size: 1.05rem; max-width: 480px;">
                        Те, кто чувствует кадр так же, как ты.<br>
                        Фотографы и видеографы для твоей истории.
                    </p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-amber btn-lg d-inline-flex align-items-center gap-2">
                        Выбрать автора <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            {{-- Форма поиска --}}
            <form action="{{ route('catalog.index') }}" method="GET" class="cine-search-bar mt-4">
                <div class="cine-search-field">
                    <label class="cine-search-label">Тип съёмки</label>
                    <select name="type" class="cine-search-control">
                        <option value="mixed">Фото + Видео</option>
                        <option value="photo">Фото</option>
                        <option value="video">Видео</option>
                    </select>
                </div>
                <div class="cine-search-field">
                    <label class="cine-search-label">Город</label>
                    <select name="city" class="cine-search-control">
                        @foreach($cities as $city)
                            <option value="{{ $city->name }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="cine-search-field">
                    <label class="cine-search-label">Дата</label>
                    <input type="date" name="date" class="cine-search-control">
                </div>
                <div class="cine-search-field">
                    <label class="cine-search-label">Бюджет</label>
                    <select class="cine-search-control">
                        <option>До 50 000 ₽</option>
                        <option>До 100 000 ₽</option>
                        <option>До 200 000 ₽</option>
                    </select>
                </div>
                <button type="submit" class="cine-search-submit">
                    Найти <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Управление каруселью --}}
    <div class="hero-controls">
        <span class="hero-counter">
            <span id="currentSlide">01</span> / <span id="totalSlides">03</span>
        </span>
        <div class="hero-progress">
            <div class="hero-progress-bar" id="progressBar" style="width: 33%;"></div>
        </div>
        <button class="hero-nav-btn" id="prevSlide" type="button">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button class="hero-nav-btn" id="nextSlide" type="button">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>
</section>

{{-- ============================================================
     СЕКЦИЯ 2: КАТЕГОРИИ СЪЁМОК
     ============================================================ --}}
@php
    $categoryImages = [
        'wedding'      => 'portfolio/port-v.png',
        'love-story'   => 'portfolio/port-m3.png',
        'portrait'     => 'portfolio/port-l.png',
        'reels'        => 'portfolio/port-s.png',
        'video-clips'  => 'portfolio/port-k.png',
        'product'      => 'portfolio/port-b.png',
        'cinema'       => 'portfolio/port-k1.png',
        'cinematic'    => 'portfolio/port-m.png',
        'fashion'      => 'portfolio/port-l1.png',
        'videographer' => 'portfolio/port-s1.png',
    ];
@endphp

<section class="py-5">
    <div class="container">
        <span class="section-eyebrow">Твоя история начинается здесь</span>
        <h2 class="section-title">Что будем снимать?</h2>
        <p class="section-subtitle">Об жанров. Бесконечно много взглядов.</p>

        <div class="category-row">
            @foreach($categories->take(6) as $category)
                <a href="{{ route('catalog.index', ['style' => $category->name]) }}" class="category-tile">
                    <img src="{{ asset('image/' . ($categoryImages[$category->slug] ?? 'portfolio/port-m.png')) }}"
                         alt="{{ $category->name }}">
                    <div class="category-tile-overlay">
                        <span class="category-tile-name">{{ $category->name }}</span>
                        <span class="category-tile-link">Смотреть <i class="bi bi-arrow-up-right"></i></span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     СЕКЦИЯ 3: ТОП АВТОРОВ
     ============================================================ --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
            <div>
                <span class="section-eyebrow">В фокусе CineFlow</span>
                <h2 class="section-title mb-0">Авторы, которых выбирают сердцем</h2>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn-ghost-light">
                Все авторы <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($topAuthors as $author)
                @include('layouts.partials.author-card', ['author' => $author])
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     СЕКЦИЯ 4: КАК ЭТО РАБОТАЕТ (киноплёнка)
     ============================================================ --}}
<section class="py-5" id="how-it-works">
    <div class="container">
        <span class="section-eyebrow">Ничего лишнего. Только Flow.</span>
        <h2 class="section-title">От идеи до первого «вау»</h2>

        <div class="film-strip"></div>

        <div class="steps-row">
            <div class="step-item">
                <div class="step-number">01</div>
                <h5 class="step-title">Выбери</h5>
                <p class="step-text">Найди автора со своим взглядом на мир.</p>
            </div>
            <div class="step-item">
                <div class="step-number">02</div>
                <h5 class="step-title">Забронируй</h5>
                <p class="step-text">Выбери дату и расскажи о своей идее.</p>
            </div>
            <div class="step-item">
                <div class="step-number">03</div>
                <h5 class="step-title">Снимем</h5>
                <p class="step-text">Будь собой. Всё остальное мы поймаем в кадре.</p>
            </div>
            <div class="step-item">
                <div class="step-number">04</div>
                <h5 class="step-title">Получи материал</h5>
                <p class="step-text">Твоя история — в личной галерее, в один клик.</p>
            </div>
        </div>

        <div class="film-strip"></div>
    </div>
</section>

{{-- ============================================================
     СЕКЦИЯ 5: ОТЗЫВ КЛИЕНТА
     ============================================================ --}}
<section class="py-5">
    <div class="container">
        <span class="section-eyebrow">По ту сторону объектива</span>
        <h2 class="section-title mb-5">Не просто кадры. Чувства.</h2>

        <div class="row align-items-center g-5">
            {{-- Карточка с видео --}}
            <div class="col-md-5">
                <div class="review-card">
                    <img src="{{ asset('image/videorofil.png') }}" alt="Отзыв">
                    <div class="review-play">
                        <i class="bi bi-play-fill"></i>
                    </div>
                </div>
            </div>

            {{-- Текст отзыва --}}
            <div class="col-md-7">
                <blockquote class="review-quote">
                    «Мы забыли, что нас снимают.<br>
                    А потом пересматривали<br>
                    этот день снова и снова».
                </blockquote>
                <p class="review-meta mb-0">
                    Анна и Михаил · Свадебная съёмка
                    <span class="review-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </span>
                </p>

                <div class="review-nav">
                    <span>01 / 08</span>
                    <button type="button"><i class="bi bi-arrow-left"></i></button>
                    <button type="button"><i class="bi bi-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection