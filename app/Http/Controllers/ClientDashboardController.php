<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientDashboardController extends Controller
{
    /**
     * Мои заказы (главная страница кабинета)
     */
    public function orders(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status');

        $query = Booking::where('client_id', $user->id)
            ->with(['author', 'service', 'review']);

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $bookings = $query->orderByDesc('created_at')->get();

        // Счётчики по статусам
        $counts = [
            'all'       => Booking::where('client_id', $user->id)->count(),
            'pending'   => Booking::where('client_id', $user->id)->where('status', 'pending')->count(),
            'confirmed' => Booking::where('client_id', $user->id)->where('status', 'confirmed')->count(),
            'in_progress' => Booking::where('client_id', $user->id)->where('status', 'in_progress')->count(),
            'completed' => Booking::where('client_id', $user->id)->where('status', 'completed')->count(),
        ];

        return view('client.orders', compact('bookings', 'counts', 'status'));
    }

    /**
     * Избранное
     */
    public function favorites()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $favorites = $user->favorites()
            ->with(['services' => fn($q) => $q->orderBy('price'), 'portfolios'])
            ->withAvg('reviews', 'rating')
            ->get();

        return view('client.favorites', compact('favorites'));
    }

    /**
     * Мои отзывы
     */
    public function reviews()
    {
        $reviews = Review::where('client_id', Auth::id())
            ->with(['author', 'booking.service'])
            ->orderByDesc('created_at')
            ->get();

        return view('client.reviews', compact('reviews'));
    }

    /**
     * Настройки профиля
     */
    public function settings()
    {
        return view('client.settings');
    }

    /**
     * Обновление профиля
     */
    public function updateSettings(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'city'  => 'nullable|string|max:100',
            'bio'   => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return back()->with('success', 'Профиль обновлён');
    }

    /**
     * Удалить автора из избранного
     */
    public function removeFavorite(int $authorId)
    {
        auth()->user()->favorites()->detach($authorId);
        return back()->with('success', 'Автор удалён из избранного');
    }

    /**
     * Добавить автора в избранное (если ещё нет)
     */
    public function addFavorite(int $authorId)
    {
        $user = auth()->user();
        if (!$user->favorites()->where('author_id', $authorId)->exists()) {
            $user->favorites()->attach($authorId);
        }
        return back()->with('success', 'Автор добавлен в избранное');
    }

    /**
     * Оставить отзыв по завершённому заказу
     */
    public function storeReview(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating'     => 'required|integer|min:1|max:5',
            'comment'    => 'nullable|string|max:1000',
        ]);

        $booking = Booking::where('id', $validated['booking_id'])
            ->where('client_id', auth()->id())
            ->where('status', 'completed')
            ->firstOrFail();

        // Защита от двойного отзыва на один заказ
        if (Review::where('booking_id', $booking->id)->exists()) {
            return back()->with('error', 'Отзыв на этот заказ уже оставлен');
        }

        Review::create([
            'booking_id' => $booking->id,
            'client_id'  => auth()->id(),
            'author_id'  => $booking->author_id,
            'rating'     => $validated['rating'],
            'comment'    => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Спасибо за отзыв!');
    }
}