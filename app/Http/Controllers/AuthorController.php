<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function show(User $author)
    {
        // Если пользователь не автор — 404
        abort_unless($author->role === 'author', 404);

        // Подгружаем все нужные связи одним запросом
        $author->load([
            'portfolios' => fn($q) => $q->orderBy('order'),
            'portfolios.category',
            'services',
            'reviews.client',
        ]);

        // Считаем количество завершённых съёмок и отзывов
        $author->loadCount([
            'authorBookings as completed_count' => fn($q) => $q->where('status', 'completed'),
            'reviews',
        ]);

        // Средний рейтинг
        $author->loadAvg('reviews', 'rating');

        // Категории, в которых у автора есть работы (для фильтров галереи)
        $authorCategories = Category::whereHas('portfolios', function ($q) use ($author) {
            $q->where('user_id', $author->id);
        })->get();

        // Ближайшие свободные даты (заглушка: следующие 4 дня после +14 дней от сегодня)
        // В будущем заменим на реальную проверку по таблице bookings
        $freeDates = collect(range(14, 45))
            ->map(fn($day) => now()->addDays($day))
            ->take(4);

        return view('authors.show', compact('author', 'authorCategories', 'freeDates'));
    }

    /**
     * Переключить автора в/из избранного (AJAX)
     */
    public function toggleFavorite(\Illuminate\Http\Request $request, User $author)
    {
        $user = $request->user();

        if ($user->favorites()->where('author_id', $author->id)->exists()) {
            $user->favorites()->detach($author->id);
            $status = 'removed';
        } else {
            $user->favorites()->attach($author->id);
            $status = 'added';
        }

        return response()->json(['status' => $status]);
    }
}