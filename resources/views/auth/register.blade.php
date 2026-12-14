@extends('layouts.app')

@section('title', 'Регистрация — CineFlow')

@section('content')

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <a href="{{ route('home') }}" class="auth-logo mb-4 d-block text-center">
                <span style="font-family:'Space Grotesk',sans-serif; font-size:1.75rem; font-weight:700; color:#fff;">
                    CineFlow <span class="text-amber">•</span>
                </span>
            </a>

            <h1 class="auth-title">Создать аккаунт</h1>
            <p class="auth-subtitle">Присоединяйся к сообществу визуальных авторов.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Имя</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}" required>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Город</label>
                    <input type="text" name="city" class="form-control"
                           value="{{ old('city', 'Москва') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Повторите пароль</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                {{-- Выбор роли --}}
                @php
                    // Приоритет: old('role') > query-параметр ?role= > 'client' по умолчанию
                    $preselectedRole = old('role', request('role', 'client'));
                @endphp
                <div class="mb-4">
                    <label class="form-label">Я хочу...</label>
                    <div class="role-options">
                        <label class="role-option {{ $preselectedRole === 'client' ? 'selected' : '' }}">
                            <input type="radio" name="role" value="client"
                                   {{ $preselectedRole === 'client' ? 'checked' : '' }}>
                            <div>
                                <div class="fw-semibold">Найти автора</div>
                                <div class="text-muted-cine small">Бронировать съёмки</div>
                            </div>
                        </label>
                        <label class="role-option {{ $preselectedRole === 'author' ? 'selected' : '' }}">
                            <input type="radio" name="role" value="author"
                                   {{ $preselectedRole === 'author' ? 'checked' : '' }}>
                            <div>
                                <div class="fw-semibold">Стать автором</div>
                                <div class="text-muted-cine small">Продавать услуги</div>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-amber w-100 mb-3">
                    Создать аккаунт <i class="bi bi-arrow-right"></i>
                </button>

                <div class="text-center text-muted-cine small">
                    Уже есть аккаунт?
                    <a href="{{ route('login') }}" class="text-amber text-decoration-none">Войти</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection