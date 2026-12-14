@extends('layouts.author')

@section('title', 'Настройки — Author Studio')

@section('content')

<div class="page-header">
    <h1 class="page-title">Настройки профиля</h1>
    <p class="page-subtitle">Обновите информацию о себе.</p>
</div>

<form action="{{ route('author.settings.update') }}" method="POST" enctype="multipart/form-data" class="settings-card">
    @csrf @method('PATCH')

    <div class="row g-4">
        <div class="col-md-4 text-center">
            <img src="{{ asset('image/' . auth()->user()->avatar) }}"
                 alt="Аватар" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
            <div>
                <label class="btn btn-sm btn-outline-dark">
                    <i class="bi bi-camera"></i> Сменить аватар
                    <input type="file" name="avatar" accept="image/*" hidden>
                </label>
            </div>
        </div>

        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Имя</label>
                <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Город</label>
                <input type="text" name="city" class="form-control" value="{{ auth()->user()->city }}">
            </div>
            <div class="mb-3">
                <label class="form-label">О себе</label>
                <textarea name="bio" class="form-control" rows="4">{{ auth()->user()->bio }}</textarea>
            </div>
            <button type="submit" class="btn btn-amber">Сохранить изменения</button>
        </div>
    </div>
</form>

@endsection