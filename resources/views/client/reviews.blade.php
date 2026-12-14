@extends('layouts.dashboard')

@section('title', 'Мои отзывы — CineFlow')

@section('content')

<div class="page-header">
    <h1 class="page-title">Мои отзывы</h1>
    <p class="page-subtitle">Оценивай съёмки и делись впечатлениями.</p>
</div>

{{-- Завершённые заказы без отзыва --}}
@php
    $completedNoReview = \App\Models\Booking::where('client_id', auth()->id())
        ->where('status', 'completed')
        ->whereDoesntHave('review')
        ->with(['author', 'service'])
        ->get();
@endphp

@if($completedNoReview->count() > 0)
    <section class="dashboard-section">
        <h2 class="section-title mb-3">Ждут отзыва</h2>
        @foreach($completedNoReview as $booking)
            <div class="cine-card p-4 mb-3" style="background:#fff;">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <h5 class="fw-bold mb-1">{{ $booking->service->title }}</h5>
                        <div class="text-muted-cine small">
                            {{ $booking->author->name }} · {{ $booking->booking_date->format('j F Y') }}
                        </div>
                    </div>
                    <button class="btn btn-amber btn-sm" data-bs-toggle="modal" data-bs-target="#reviewModal{{ $booking->id }}">
                        <i class="bi bi-star"></i> Оставить отзыв
                    </button>
                </div>
            </div>

            {{-- Модалка отзыва --}}
            <div class="modal fade" id="reviewModal{{ $booking->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <form class="modal-content" action="{{ route('client.reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                        <div class="modal-header">
                            <h5 class="modal-title">Отзыв о съёмке</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Оценка</label>
                                <div class="rating-input">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" id="star{{ $booking->id }}_{{ $i }}" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }}>
                                        <label for="star{{ $booking->id }}_{{ $i }}"><i class="bi bi-star-fill"></i></label>
                                    @endfor
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Комментарий</label>
                                <textarea name="comment" class="form-control" rows="4" placeholder="Расскажи, как прошла съёмка..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                            <button type="submit" class="btn btn-amber">Отправить</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </section>
@endif

{{-- Уже оставленные отзывы --}}
<section class="dashboard-section">
    <h2 class="section-title mb-3">Мои отзывы</h2>
    @if($reviews->count() > 0)
        @foreach($reviews as $review)
            <div class="cine-card p-4 mb-3" style="background:#fff;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="fw-bold">{{ $review->author->name }}</div>
                        <div class="text-muted-cine small">{{ $review->booking->service->title }} · {{ $review->created_at->format('j F Y') }}</div>
                    </div>
                    <div class="text-amber">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                </div>
                @if($review->comment)
                    <p class="text-muted-cine small mb-0">{{ $review->comment }}</p>
                @endif
            </div>
        @endforeach
    @else
        <div class="text-center py-5">
            <i class="bi bi-chat-left-text fs-1 text-muted-cine d-block mb-3"></i>
            <p class="text-muted-cine">Ты ещё не оставлял отзывов.</p>
        </div>
    @endif
</section>

@endsection