{{-- Карточка автора (кликабельная) --}}
<div class="col-md-6 col-lg-4">
    <a href="{{ route('authors.show', $author) }}" class="cine-card-link d-block h-100 text-decoration-none">
        <div class="cine-card h-100">

            {{-- Превью портфолио --}}
            <div class="author-card-media">
                <img src="{{ $author->portfolios->first()?->url ?? asset('image/portfolio/port-m.png') }}"
                     alt="{{ $author->name }}">

                {{-- Сердечко "В избранное" (поверх ссылки) --}}
                @php
                    $isFav = auth()->check()
                        && auth()->user()->favorites()->where('author_id', $author->id)->exists();
                @endphp
                <button class="btn-favorite {{ $isFav ? 'active' : '' }}"
                        title="В избранное"
                        data-author-id="{{ $author->id }}"
                        onclick="event.preventDefault(); event.stopPropagation();">
                    <i class="bi {{ $isFav ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                </button>

                {{-- Бейдж длительности --}}
                <span class="badge-duration">
                    <i class="bi bi-play-fill"></i> SHOWREEL 00:24
                </span>
            </div>

            {{-- Контент --}}
            <div class="p-3">
                {{-- Аватар + имя --}}
                <div class="d-flex align-items-center gap-3 mb-2">
                    <img src="{{ asset('image/' . $author->avatar) }}"
                         alt="{{ $author->name }}"
                         class="rounded-circle"
                         width="44" height="44"
                         style="object-fit: cover;">
                    <div>
                        <div class="fw-semibold text-white">{{ $author->name }}</div>
                        <div class="text-muted-cine small">
                            {{ $author->services->first()?->type === 'mixed' ? 'Фото · Видео' : ($author->services->first()?->type === 'video' ? 'Видеограф' : 'Фотограф') }}
                            / {{ $author->services->first()?->category?->name ?? 'Кинематограф' }}
                        </div>
                    </div>
                </div>

                {{-- Рейтинг --}}
                <div class="d-flex align-items-center gap-2 text-muted-cine small mb-3">
                    <span class="text-amber">
                        <i class="bi bi-star-fill"></i>
                        {{ number_format($author->reviews_avg_rating ?? 4.9, 1) }}
                    </span>
                </div>

                <hr class="border-secondary">

                {{-- Съёмки (слева) + Цена (справа) --}}
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted-cine small">
                        {{ $author->completed_count ?? $author->completed_bookings_count ?? 0 }} съёмок
                    </span>
                    <span class="fw-bold text-white">
                        от {{ $author->services->min('price')
                            ? number_format((float)$author->services->min('price'), 0, ',', ' ') . ' ₽'
                            : '—' }}
                    </span>
                </div>
            </div>
        </div>
    </a>
</div>