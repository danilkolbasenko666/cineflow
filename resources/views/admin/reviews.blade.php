@extends('layouts.admin')

@section('title', 'Отзывы — Control Room')
@section('page-title', 'Отзывы')
@section('page-subtitle', 'Модерация отзывов клиентов.')

@section('content')

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Клиент</th>
                <th>Автор</th>
                <th>Услуга</th>
                <th>Оценка</th>
                <th>Комментарий</th>
                <th>Дата</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $review)
                <tr>
                    <td>{{ $review->client->name }}</td>
                    <td>{{ $review->author->name }}</td>
                    <td class="text-muted-cine">{{ $review->booking->service->title }}</td>
                    <td class="text-amber">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </td>
                    <td class="text-muted-cine" style="max-width:250px;">{{ Str::limit($review->comment ?? '—', 60) }}</td>
                    <td class="text-muted-cine">{{ $review->created_at->format('j M Y') }}</td>
                    <td>
                        <form action="{{ route('admin.reviews.delete', $review) }}" method="POST" onsubmit="return confirm('Удалить отзыв?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-admin-ghost" style="color:#EF4444;"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-3">{{ $reviews->links() }}</div>
</div>

@endsection