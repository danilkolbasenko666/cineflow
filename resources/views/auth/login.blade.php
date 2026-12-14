@extends('layouts.app')

@section('title', 'Вход — CineFlow')

@section('content')

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <a href="{{ route('home') }}" class="auth-logo mb-4 d-block text-center">
                <span style="font-family:'Space Grotesk',sans-serif; font-size:1.75rem; font-weight:700; color:#fff;">
                    CineFlow <span class="text-amber">•</span>
                </span>
            </a>

            <h1 class="auth-title">С возвращением</h1>
            <p class="auth-subtitle">Войди, чтобы продолжить свою историю.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                @error('email')
                    <div class="alert alert-danger py-2 small">{{ $message }}</div>
                @enderror

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Запомнить меня</label>
                </div>

                <button type="submit" class="btn btn-amber w-100 mb-3">
                    Войти <i class="bi bi-arrow-right"></i>
                </button>

                <div class="text-center text-muted-cine small">
                    Ещё нет аккаунта?
                    <a href="{{ route('register') }}" class="text-amber text-decoration-none">Создать</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection