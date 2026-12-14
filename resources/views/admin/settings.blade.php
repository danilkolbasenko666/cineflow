@extends('layouts.admin')

@section('title', 'Настройки — Control Room')
@section('page-title', 'Настройки')
@section('page-subtitle', 'Конфигурация платформы.')

@section('content')

<div class="row g-3">
    <div class="col-md-6">
        <div class="admin-table-card">
            <h5>Комиссия студии</h5>
            <div class="subtitle">Процент от каждого бронирования</div>
            <form method="POST" action="{{ route('admin.settings.update') }}" class="d-flex gap-2 align-items-center">
                @csrf @method('PATCH')
                <input type="number" name="commission" class="admin-form-control" value="{{ $commission }}" min="0" max="50" step="0.5" style="width:120px;">
                <span class="fs-4 fw-bold">%</span>
                <button type="submit" class="btn-admin-amber">Сохранить</button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="admin-table-card">
            <h5>Системная информация</h5>
            <div class="subtitle">Технические параметры</div>
            <div class="mb-2"><span class="text-muted-cine">Версия Laravel:</span> <span class="fw-semibold">{{ app()->version() }}</span></div>
            <div class="mb-2"><span class="text-muted-cine">Версия PHP:</span> <span class="fw-semibold">{{ PHP_VERSION }}</span></div>
            <div class="mb-2"><span class="text-muted-cine">Окружение:</span> <span class="fw-semibold">{{ app()->environment() }}</span></div>
            <div><span class="text-muted-cine">Часовой пояс:</span> <span class="fw-semibold">{{ config('app.timezone') }}</span></div>
        </div>
    </div>
</div>

@endsection