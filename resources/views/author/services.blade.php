@extends('layouts.author')

@section('title', 'Мои услуги — Author Studio')

@section('content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Мои услуги</h1>
            <p class="page-subtitle">Создавайте и редактируйте пакеты съёмок.</p>
        </div>
        <button class="btn btn-amber" data-bs-toggle="modal" data-bs-target="#newServiceModal">
            + Новый пакет
        </button>
    </div>
</div>

<div class="row g-3">
    @foreach($services as $service)
        <div class="col-md-6 col-lg-4">
            <div class="cine-card p-4 h-100" style="background:#fff;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="fw-bold mb-0">{{ $service->title }}</h5>
                    @if($service->is_popular)
                        <span class="badge bg-warning text-dark">Популярная</span>
                    @endif
                </div>
                <div class="text-muted-cine small mb-3">{{ $service->description }}</div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fs-5 fw-bold">{{ $service->formatted_price }}</div>
                    <div class="text-muted-cine small">{{ $service->duration_hours }} ч</div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#editService{{ $service->id }}">
                        Изменить
                    </button>
                    <form action="{{ route('author.services.delete', $service) }}" method="POST" onsubmit="return confirm('Удалить услугу?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Модальное окно новой услуги --}}
<div class="modal fade" id="newServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" action="{{ route('author.services.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Новый пакет услуг</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Название</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Описание</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Тип</label>
                    <select name="type" class="form-select">
                        <option value="photo">Фото</option>
                        <option value="video">Видео</option>
                        <option value="mixed">Фото + Видео</option>
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col">
                        <label class="form-label">Цена, ₽</label>
                        <input type="number" name="price" class="form-control" required min="0">
                    </div>
                    <div class="col">
                        <label class="form-label">Длительность, ч</label>
                        <input type="number" name="duration_hours" class="form-control" required min="1" max="24">
                    </div>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_popular" class="form-check-input" id="isPopular">
                    <label class="form-check-label" for="isPopular">Пометить как популярную</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="submit" class="btn btn-amber">Создать</button>
            </div>
        </form>
    </div>
</div>

@endsection