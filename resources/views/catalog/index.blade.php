@extends('layouts.app')

@section('title', 'Каталог авторов — CineFlow')

@section('content')

<div class="container" style="padding-top: 110px;">

    {{-- Хлебные крошки --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small text-muted-cine">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}" class="text-muted-cine">Главная</a>
            </li>
            <li class="breadcrumb-item active">Каталог авторов</li>
        </ol>
    </nav>

    {{-- Заголовок --}}
    <h1 class="display-title mb-2" style="font-size: clamp(2rem, 5vw, 3.5rem);">
        Твой автор. Твой вайб.
    </h1>
    <p class="text-muted-cine mb-4">Найди человека, который увидит твою историю по-новому.</p>

    <div class="row g-4">

        {{-- ===== ФИЛЬТРЫ ===== --}}
        <div class="col-lg-3">
            <div class="cine-card p-4 sticky-lg-top" style="top: 90px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Фильтры</h5>
                    <a href="{{ route('catalog.index') }}" class="text-amber small">Сбросить</a>
                </div>

                <form action="{{ route('catalog.index') }}" method="GET">

                    {{-- Тип съёмки --}}
                    <div class="mb-4">
                        <label class="text-muted-cine small text-uppercase mb-2">Тип съёмки</label>
                        @foreach(['photo' => 'Фото', 'video' => 'Видео', 'mixed' => 'Фото + Видео'] as $key => $label)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="type"
                                       value="{{ $key }}" id="type_{{ $key }}"
                                       {{ ($filters['type'] ?? '') === $key ? 'checked' : '' }}>
                                <label class="form-check-label" for="type_{{ $key }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>

                    {{-- Бюджет --}}
                    <div class="mb-4">
                        <label class="text-muted-cine small text-uppercase mb-2">Бюджет, ₽</label>
                        <div class="d-flex gap-2 mb-2">
                            <input type="number" name="min_price"
                                   value="{{ $filters['min_price'] ?? 5000 }}"
                                   class="form-control form-control-sm bg-cine-card border-secondary text-white"
                                   placeholder="от">
                            <input type="number" name="max_price"
                                   value="{{ $filters['max_price'] ?? 50000 }}"
                                   class="form-control form-control-sm bg-cine-card border-secondary text-white"
                                   placeholder="до">
                        </div>
                    </div>

                    {{-- Город --}}
                    <div class="mb-4">
                        <label class="text-muted-cine small text-uppercase mb-2">Город</label>
                        <select name="city" class="form-select bg-cine-card border-secondary text-white">
                            @foreach($cities as $city)
                                <option value="{{ $city->name }}"
                                    {{ ($filters['city'] ?? '') === $city->name ? 'selected' : '' }}>
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Рейтинг --}}
                    <div class="mb-4">
                        <label class="text-muted-cine small text-uppercase mb-2">Рейтинг</label>
                        <button type="submit" name="rating" value="4.8"
                                class="cine-chip {{ ($filters['rating'] ?? '') == 4.8 ? 'active' : '' }}">
                            <i class="bi bi-star-fill text-amber"></i> 4.8 и выше
                        </button>
                    </div>

                    {{-- Стиль --}}
                    <div class="mb-4">
                        <label class="text-muted-cine small text-uppercase mb-2">Стиль</label>
                        <div class="d-flex flex-column gap-2">
                            @foreach(['Кинематограф', 'Минимализм', 'Репортаж'] as $style)
                                <button type="submit" name="style" value="{{ $style }}"
                                        class="cine-chip text-start {{ ($filters['style'] ?? '') === $style ? 'active' : '' }}">
                                    {{ $style }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'popular' }}">
                    <button class="btn btn-amber w-100">Показать результаты</button>
                </form>
            </div>
        </div>

        {{-- ===== СЕТКА АВТОРОВ ===== --}}
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-muted-cine">
                    {{ $authors->total() }} авторов в {{ $filters['city'] ?? 'Москве' }}
                </span>
                <div class="dropdown">
                    <button class="btn btn-sm bg-cine-card border-secondary text-white dropdown-toggle"
                            data-bs-toggle="dropdown">
                        {{ match($filters['sort'] ?? 'popular') {
                            'popular' => 'По популярности',
                            'price_asc' => 'Сначала дешёвые',
                            'price_desc' => 'Сначала дорогие',
                            'rating' => 'По рейтингу',
                            default => 'По популярности'
                        } }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}">По популярности</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'rating']) }}">По рейтингу</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}">Сначала дешёвые</a></li>
                        <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}">Сначала дорогие</a></li>
                    </ul>
                </div>
            </div>

            <div class="row g-4">
                @forelse($authors as $author)
                    @include('layouts.partials.author-card', ['author' => $author])
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-camera-reels fs-1 text-muted-cine"></i>
                        <p class="text-muted-cine mt-3">По этим фильтрам авторов не нашлось.</p>
                    </div>
                @endforelse
            </div>

            {{-- Пагинация --}}
            <div class="d-flex justify-content-center mt-5">
                {{ $authors->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

@endsection