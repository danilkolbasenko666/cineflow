@extends('layouts.admin')

@section('title', 'Категории — Control Room')
@section('page-title', 'Категории')
@section('page-subtitle', 'Управление направлениями съёмки.')

@section('content')

<div class="admin-table-card">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="row g-2 mb-3">
        @csrf
        <div class="col-md-4">
            <input type="text" name="name" class="admin-form-control w-100" placeholder="Название" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="slug" class="admin-form-control w-100" placeholder="slug (латиницей)" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="icon" class="admin-form-control w-100" placeholder="Иконка (эмодзи)">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-admin-amber w-100">+ Добавить</button>
        </div>
    </form>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Slug</th>
                <th>Иконка</th>
                <th>Услуг</th>
                <th>Работ</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>
                    <td class="fw-semibold">{{ $cat->name }}</td>
                    <td class="text-muted-cine">{{ $cat->slug }}</td>
                    <td>{{ $cat->icon ?? '—' }}</td>
                    <td>{{ $cat->services_count }}</td>
                    <td>{{ $cat->portfolios_count }}</td>
                    <td>
                        <form action="{{ route('admin.categories.delete', $cat) }}" method="POST" onsubmit="return confirm('Удалить категорию?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-admin-ghost" style="color:#EF4444;"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection