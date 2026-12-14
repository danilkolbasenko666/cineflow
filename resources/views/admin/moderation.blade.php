@extends('layouts.admin')

@section('title', 'Модерация — Control Room')
@section('page-title', 'Модерация авторов')
@section('page-subtitle', 'Проверяем качество, а не количество.')

@section('content')

<div class="admin-table-card">
    @if($pendingAuthors->count() > 0)
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Автор</th>
                    <th>Email</th>
                    <th>Город</th>
                    <th>Услуг</th>
                    <th>Работ</th>
                    <th>Дата</th>
                    <th>Решение</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingAuthors as $author)
                    <tr>
                        <td>
                            <div class="admin-user-cell">
                                <img src="{{ $author->avatar ? asset('image/' . $author->avatar) : 'https://i.pravatar.cc/80?u=' . $author->id }}" alt="">
                                <div>
                                    <div class="fw-semibold">{{ $author->name }}</div>
                                    <div class="text-muted-cine small">{{ $author->bio ? Str::limit($author->bio, 40) : '—' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted-cine">{{ $author->email }}</td>
                        <td class="text-muted-cine">{{ $author->city ?? '—' }}</td>
                        <td>{{ $author->services->count() }}</td>
                        <td>{{ $author->portfolios->count() }}</td>
                        <td class="text-muted-cine">{{ $author->created_at->format('j F Y') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('admin.authors.verify', $author) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-admin-amber">Одобрить</button>
                                </form>
                                <form action="{{ route('admin.authors.reject', $author) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-admin-ghost">Отклонить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">{{ $pendingAuthors->links() }}</div>
    @else
        <div class="text-center py-5 text-muted-cine">
            <i class="bi bi-shield-check fs-1 d-block mb-2"></i>
            Все авторы проверены
        </div>
    @endif
</div>

@endsection