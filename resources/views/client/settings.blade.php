@extends('layouts.dashboard')

@section('title', 'Настройки — CineFlow')

@section('content')

<div class="page-header">
    <h1 class="page-title">Настройки</h1>
    <p class="page-subtitle">Управляй своим профилем.</p>
</div>

<form action="{{ route('client.settings.update') }}" method="POST" class="settings-card">
    @csrf @method('PATCH')

    <div class="row g-4">
        <div class="col-md-3 text-center">
            <img src="{{ auth()->user()->avatar ? asset('image/' . auth()->user()->avatar) : 'https://i.pravatar.cc/120?u=' . auth()->user()->id }}"
                 alt="Аватар" class="rounded-circle mb-3" width="120" height="120" style="object-fit: cover;">
            <div class="text-muted-cine small">{{ auth()->user()->email }}</div>
        </div>
        <div class="col-md-9">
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