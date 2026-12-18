@extends('layouts.author')

@section('title', 'Мои услуги — CineFlow')

@section('content')

{{-- Шапка страницы: заголовок слева, кнопка справа --}}
<div class="section-header">
    <div class="page-header mb-0">
        <h1 class="page-title">Мои услуги</h1>
        <p class="page-subtitle">Создавайте и редактируйте пакеты съёмок.</p>
    </div>
    <button class="btn btn-amber" data-bs-toggle="modal" data-bs-target="#addServiceModal">
        + Новая услуга
    </button>
</div>

{{-- Список услуг --}}
<div class="row g-4 mt-2">
    @forelse($services as $service)
        <div class="col-md-6 col-lg-4">
            <div class="settings-card h-100">
                <h5 class="fw-bold mb-1">{{ $service->title }}</h5>
                <p class="text-muted-cine small mb-3">{{ $service->description }}</p>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fs-5 fw-bold">{{ number_format($service->price, 0, ',', ' ') }} ₽</span>
                    <span class="text-muted-cine small">{{ $service->duration_hours }} ч</span>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-dark"
                            data-bs-toggle="modal" data-bs-target="#editService{{ $service->id }}">
                        Изменить
                    </button>
                    <form action="{{ route('author.services.delete', $service) }}" method="POST"
                          onsubmit="return confirm('Удалить услугу?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="settings-card text-center py-5">
                <i class="bi bi-briefcase fs-1 text-muted-cine d-block mb-3"></i>
                <p class="text-muted-cine mb-0">Пока нет услуг — добавьте первый пакет съёмки</p>
            </div>
        </div>
    @endforelse
</div>

{{-- Модальное окно добавления --}}
<div class="modal fade" id="addServiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content text-dark">
            <form method="POST" action="{{ route('author.services.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Новая услуга</h5>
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
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">Цена, ₽</label>
                            <input type="number" name="price" class="form-control" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Длительность, ч</label>
                            <input type="number" name="duration_hours" class="form-control" min="1" max="24" value="3" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Тип</label>
                        <select name="type" class="form-select">
                            <option value="photo">Фото</option>
                            <option value="video">Видео</option>
                            <option value="mixed">Фото + Видео</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Категория</label>
                        <select name="category_id" class="form-select">
                            <option value="">Без категории</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_popular" value="1" class="form-check-input" id="isPopular">
                        <label class="form-check-label" for="isPopular">Пометить как «Выбор клиентов»</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button type="submit" class="btn btn-amber">Создать</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection