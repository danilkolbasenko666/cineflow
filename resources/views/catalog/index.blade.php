@extends('layouts.app')

@section('title', 'Каталог авторов — CineFlow')

@section('content')

{{-- ===== ХЛЕБНЫЕ КРОШКИ ===== --}}
<div class="container" style="padding-top: 7rem; padding-bottom: 0.5rem; position: relative; z-index: 1;">
    <nav style="font-size: 0.9rem; display: block;">
        <a href="{{ route('home') }}" style="color: #ffffff; text-decoration: none;">Главная</a>
        <span style="color: #A0A0A8; margin: 0 0.5rem;">/</span>
        <span style="color: #A0A0A8;">Каталог авторов</span>
    </nav>
</div>

{{-- ===== ЗАГОЛОВОК ===== --}}
<section class="container py-4">
    <h1 class="section-title">Твой автор. Твой вайб.</h1>
    <p class="section-subtitle">Найди человека, который увидит твою историю по-новому.</p>
</section>

{{-- ===== КАТАЛОГ С ФИЛЬТРАМИ ===== --}}
<section class="container pb-5">
    <div class="row g-4">

        {{-- ===== ЛЕВОЕ МЕНЮ ФИЛЬТРОВ ===== --}}
        <div class="col-lg-3">
            <div class="filter-panel">

                {{-- Заголовок + Сбросить  --}}
                <div class="filter-header">
                    <h2 class="filter-title">Фильтры</h2>
                    <a href="{{ route('catalog.index') }}" class="filter-reset">Сбросить</a>
                </div>

                <form method="GET" action="{{ route('catalog.index') }}" id="filterForm">

                    {{-- ТИП СЪЁМКИ --}}
                    <div class="filter-section">
                        <div class="filter-label">ТИП СЪЁМКИ</div>
                        <label class="filter-check">
                            <input type="checkbox" name="type" value="photo"
                                   {{ request('type') === 'photo' ? 'checked' : '' }}>
                            <span class="checkmark"></span>
                            <span>Фото</span>
                        </label>
                        <label class="filter-check">
                            <input type="checkbox" name="type" value="video"
                                   {{ request('type') === 'video' ? 'checked' : '' }}>
                            <span class="checkmark"></span>
                            <span>Видео</span>
                        </label>
                        <label class="filter-check">
                            <input type="checkbox" name="type" value="mixed"
                                   {{ request('type') === 'mixed' ? 'checked' : '' }}>
                            <span class="checkmark"></span>
                            <span>Фото + Видео</span>
                        </label>
                    </div>

                    {{-- БЮДЖЕТ  --}}
                    <div class="filter-section">
                        <div class="filter-label">БЮДЖЕТ, ₽</div>
                        <div class="budget-display">
                            <span>от <span id="minBudgetDisplay">{{ request('min_price', 5000) }}</span></span>
                            <span>до <span id="maxBudgetDisplay">{{ request('max_price', 50000) }}</span></span>
                        </div>
                        <div class="range-slider-container" id="rangeContainer">
                            <div class="range-track"></div>
                            <div class="range-fill" id="rangeFill"></div>
                            <input type="range" id="minBudget" name="min_price"
                                   min="0" max="100000" step="1000"
                                   value="{{ request('min_price', 5000) }}"
                                   class="range-slider">
                            <input type="range" id="maxBudget" name="max_price"
                                   min="0" max="100000" step="1000"
                                   value="{{ request('max_price', 50000) }}"
                                   class="range-slider">
                        </div>
                    </div>

                    {{-- ГОРОД --}}
                    <div class="filter-section">
                        <div class="filter-label">ГОРОД</div>
                        <select name="city" class="filter-select">
                            <option value="">Любой город</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->name }}"
                                        {{ ($selectedCity ?? '') === $city->name ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- РЕЙТИНГ --}}
                    <div class="filter-section">
                        <div class="filter-label">РЕЙТИНГ</div>
                        <label class="filter-rating-chip">
                            <input type="radio" name="rating" value="4.8"
                                   {{ request('rating') === '4.8' ? 'checked' : '' }}>
                            <span class="rating-chip-content">
                                <i class="bi bi-star-fill"></i> 4.8 и выше
                            </span>
                        </label>
                    </div>

                    {{-- СТИЛЬ --}}
                    <div class="filter-section">
                        <div class="filter-label">СТИЛЬ</div>
                        <label class="filter-style-chip">
                            <input type="radio" name="style" value="cinematograph"
                                   {{ request('style') === 'cinematograph' ? 'checked' : '' }}>
                            <span>Кинематограф</span>
                        </label>
                        <label class="filter-style-chip">
                            <input type="radio" name="style" value="minimalism"
                                   {{ request('style') === 'minimalism' ? 'checked' : '' }}>
                            <span>Минимализм</span>
                        </label>
                        <label class="filter-style-chip">
                            <input type="radio" name="style" value="reportage"
                                   {{ request('style') === 'reportage' ? 'checked' : '' }}>
                            <span>Репортаж</span>
                        </label>
                    </div>

                    <button type="submit" class="filter-submit-btn">Показать результаты</button>

                </form>
            </div>
        </div>

        {{-- ===== СПИСОК АВТОРОВ ===== --}}
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="text-muted-cine">
                    <strong class="text-white">{{ $authors->total() }}</strong> авторов в {{ $selectedCity ?? 'Москве' }}
                </div>
                <div class="sort-dropdown">
                    <select class="sort-select" onchange="location.href=this.value">
                        <option value="{{ route('catalog.index', array_merge(request()->query(), ['sort' => 'popular'])) }}"
                                {{ request('sort', 'popular') === 'popular' ? 'selected' : '' }}>
                            По популярности
                        </option>
                        <option value="{{ route('catalog.index', array_merge(request()->query(), ['sort' => 'rating'])) }}"
                                {{ request('sort') === 'rating' ? 'selected' : '' }}>
                            По рейтингу
                        </option>
                        <option value="{{ route('catalog.index', array_merge(request()->query(), ['sort' => 'price_asc'])) }}"
                                {{ request('sort') === 'price_asc' ? 'selected' : '' }}>
                            Цена: по возрастанию
                        </option>
                        <option value="{{ route('catalog.index', array_merge(request()->query(), ['sort' => 'price_desc'])) }}"
                                {{ request('sort') === 'price_desc' ? 'selected' : '' }}>
                            Цена: по убыванию
                        </option>
                    </select>
                </div>
            </div>

            <div class="row g-4">
                @foreach($authors as $author)
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('authors.show', $author) }}" class="cine-card-link d-block h-100 text-decoration-none">
                            <div class="cine-card h-100">

                                {{-- Превью портфолио --}}
                                <div class="author-card-media">
                                    <img src="{{ $author->portfolios->first()?->url ?? asset('image/portfolio/port-m.png') }}"
                                         alt="{{ $author->name }}">

                                    {{-- Сердечко "В избранное" --}}
                                    @php
                                        $isFav = auth()->check()
                                            && auth()->user()->favorites()->where('author_id', $author->id)->exists();
                                    @endphp
                                    <button class="btn-favorite {{ $isFav ? 'active' : '' }}"
                                            title="В избранное"
                                            data-author-id="{{ $author->id }}">
                                        <i class="bi {{ $isFav ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                    </button>
                                </div>

                                {{-- Контент --}}
                                <div class="p-3">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="{{ $author->avatar ? asset('image/' . $author->avatar) : 'https://i.pravatar.cc/80?u=' . $author->id }}"
                                             alt="{{ $author->name }}"
                                             class="rounded-circle"
                                             width="44" height="44"
                                             style="object-fit: cover;">
                                        <div>
                                            <div class="fw-semibold text-white">{{ $author->name }}</div>
                                            <div class="text-muted-cine small">
                                                {{ $author->services->first()?->category?->name ?? 'Кинематограф' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center gap-2 text-muted-cine small mb-3">
                                        <span class="text-amber">
                                            <i class="bi bi-star-fill"></i>
                                            {{ number_format($author->reviews_avg_rating ?? 4.9, 1) }}
                                        </span>
                                        <span>·</span>
                                        <span>{{ $author->completed_count ?? 84 }} заказа</span>
                                    </div>

                                    <hr class="border-secondary">

                                    <div class="fw-bold text-white">
                                        от {{ number_format((float)($author->services->min('price') ?? 12000), 0, ',', ' ') }} ₽
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            @if($authors->hasMorePages())
                <div class="text-center mt-5">
                    <a href="{{ $authors->nextPageUrl() }}" class="btn btn-ghost-light px-5 py-3">
                        Показать ещё {{ $authors->perPage() }} авторов
                    </a>
                </div>
            @endif
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Ползунок бюджета 
    const minBudget = document.getElementById('minBudget');
    const maxBudget = document.getElementById('maxBudget');
    const minDisplay = document.getElementById('minBudgetDisplay');
    const maxDisplay = document.getElementById('maxBudgetDisplay');
    const rangeFill = document.getElementById('rangeFill');

    function updateBudget() {
        let min = parseInt(minBudget.value);
        let max = parseInt(maxBudget.value);

        if (min > max) {
            [min, max] = [max, min];
            minBudget.value = min;
            maxBudget.value = max;
        }

        minDisplay.textContent = min.toLocaleString('ru-RU');
        maxDisplay.textContent = max.toLocaleString('ru-RU');

        const minPercent = (min / 100000) * 100;
        const maxPercent = (max / 100000) * 100;
        rangeFill.style.left = minPercent + '%';
        rangeFill.style.width = (maxPercent - minPercent) + '%';
    }

    minBudget.addEventListener('input', updateBudget);
    maxBudget.addEventListener('input', updateBudget);
    updateBudget();
</script>
@endpush