@extends('layouts.dashboard')

@section('title', 'Избранное — CineFlow')

@section('content')

<div class="page-header">
    <h1 class="page-title">Избранное</h1>
    <p class="page-subtitle">Авторы, которые ты сохранил для сравнения.</p>
</div>

@php $favorites = auth()->user()->favorites()->with(['services' => fn($q) => $q->orderBy('price'), 'portfolios'])->withAvg('reviews', 'rating')->get(); @endphp

@if($favorites->count() > 0)
    <div class="d-flex justify-content-end mb-3">
        <button class="btn-compare" onclick="alert('Функция сравнения в разработке')">
            Сравнить <i class="bi bi-arrow-right"></i>
        </button>
    </div>

    <div class="row g-3">
        @foreach($favorites as $fav)
            <div class="col-md-6 col-lg-4">
                <div class="fav-card h-100">
                    <a href="{{ route('authors.show', $fav) }}" class="d-block text-decoration-none">
                        <div class="fav-card-media">
                            <img src="{{ $fav->portfolios->first()?->url ?? asset('image/portfolio/port-m.png') }}" alt="{{ $fav->name }}">
                        </div>
                    </a>
                    <div class="fav-card-body">
                        <div class="fav-card-author">
                            <img src="{{ $fav->avatar ? asset('image/' . $fav->avatar) : 'https://i.pravatar.cc/80?u=' . $fav->id }}" alt="">
                            <div class="flex-grow-1">
                                <a href="{{ route('authors.show', $fav) }}" class="fw-semibold text-dark text-decoration-none">{{ $fav->name }}</a>
                                <div class="text-muted-cine small">
                                    <i class="bi bi-star-fill text-amber"></i> {{ number_format($fav->reviews_avg_rating ?? 4.9, 1) }}
                                    · от {{ number_format((float)$fav->services->min('price'), 0, ',', ' ') }} ₽
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('client.favorites.remove', $fav->id) }}" method="POST" class="mt-2">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-secondary w-100">
                                <i class="bi bi-heart-fill text-danger"></i> Убрать из избранного
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-heart fs-1 text-muted-cine d-block mb-3"></i>
        <p class="text-muted-cine">В избранном пока пусто.</p>
        <a href="{{ route('catalog.index') }}" class="btn btn-amber">Найти автора</a>
    </div>
@endif

@endsection