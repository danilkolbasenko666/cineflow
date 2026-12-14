@extends('layouts.admin')

@section('title', 'Пользователи — Control Room')
@section('page-title', 'Пользователи')
@section('page-subtitle', 'Управление учётными записями.')

@section('content')

<div class="admin-table-card">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="search" class="admin-form-control w-100" placeholder="Поиск по имени или email..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="role" class="admin-form-control w-100">
                <option value="">Все роли</option>
                <option value="client" {{ request('role') === 'client' ? 'selected' : '' }}>Клиент</option>
                <option value="author" {{ request('role') === 'author' ? 'selected' : '' }}>Автор</option>
                <option value="manager" {{ request('role') === 'manager' ? 'selected' : '' }}>Менеджер</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Админ</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="verified" class="admin-form-control w-100">
                <option value="">Любой статус</option>
                <option value="1" {{ request('verified') === '1' ? 'selected' : '' }}>Верифицирован</option>
                <option value="0" {{ request('verified') === '0' ? 'selected' : '' }}>Не верифицирован</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-admin-amber w-100">Фильтр</button>
        </div>
    </form>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Пользователь</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Верификация</th>
                <th>Регистрация</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>
                        <div class="admin-user-cell">
                            <img src="{{ $user->avatar ? asset('image/' . $user->avatar) : 'https://i.pravatar.cc/80?u=' . $user->id }}" alt="">
                            <div>
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <div class="text-muted-cine small">ID: {{ $user->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-muted-cine">{{ $user->email }}</td>
                    <td>
                        <form action="{{ route('admin.users.role', $user) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <select name="role" class="admin-form-control" onchange="this.form.submit()" style="padding:0.25rem 0.5rem; font-size:0.8rem;">
                                @foreach(['client','author','manager','admin'] as $role)
                                    <option value="{{ $role }}" {{ $user->role === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td>
                        @if($user->is_verified)
                            <span class="badge bg-success bg-opacity-25 text-success">✓</span>
                        @else
                            <span class="badge bg-secondary bg-opacity-25 text-secondary">—</span>
                        @endif
                    </td>
                    <td class="text-muted-cine">{{ $user->created_at->format('j M Y') }}</td>
                    <td>
                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-admin-ghost" style="font-size:0.8rem;">
                                    {{ ($user->is_active ?? true) ? 'Заблокировать' : 'Разблокировать' }}
                                </button>
                            </form>
                        @else
                            <span class="text-muted-cine small">Вы</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-3">{{ $users->links() }}</div>
</div>

@endsection