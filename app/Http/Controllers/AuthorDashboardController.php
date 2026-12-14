<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthorDashboardController extends Controller
{
    /**
     * Обзор — дашборд с метриками и последними заявками
     */
    public function index()
    {
        $author = auth()->user();

        // Метрики
        $metrics = [
            'views'     => $author->views_count ?? 0,
            'orders'    => Booking::where('author_id', $author->id)
                ->whereIn('status', ['pending', 'confirmed', 'in_progress', 'completed'])
                ->count(),
            'income'    => Booking::where('author_id', $author->id)
                ->where('status', 'completed')
                ->sum('total_price'),
            'commission' => 10, // %
        ];

        $metrics['commission_amount'] = round($metrics['income'] * $metrics['commission'] / 100);
        $metrics['net_income'] = $metrics['income'] - $metrics['commission_amount'];

        // Входящие заявки (pending)
        $pendingBookings = Booking::where('author_id', $author->id)
            ->where('status', 'pending')
            ->with(['client', 'service'])
            ->orderBy('booking_date')
            ->get();

        // Активные заказы (confirmed + in_progress)
        $activeBookings = Booking::where('author_id', $author->id)
            ->whereIn('status', ['confirmed', 'in_progress'])
            ->with(['client', 'service'])
            ->orderBy('booking_date')
            ->get();

        return view('author.dashboard', compact('author', 'metrics', 'pendingBookings', 'activeBookings'));
    }

    /**
     * Заявки — все входящие бронирования
     */
    public function bookings()
    {
        $author = auth()->user();
        $status = request()->query('status');

        $query = Booking::where('author_id', $author->id)
            ->with(['client', 'service']);

        if ($status) {
            $query->where('status', $status);
        } else {
            $query->whereIn('status', ['pending', 'confirmed', 'in_progress']);
        }

        $bookings = $query->orderByDesc('created_at')->get();

        return view('author.bookings', compact('bookings', 'status'));
    }

    /**
     * Подтвердить заявку
     */
    public function confirmBooking(Booking $booking)
    {
        abort_unless($booking->author_id === auth()->id(), 403);

        $booking->update(['status' => 'confirmed']);

        return back()->with('success', 'Заявка подтверждена');
    }

    /**
     * Отклонить заявку
     */
    public function cancelBooking(Booking $booking)
    {
        abort_unless($booking->author_id === auth()->id(), 403);

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Заявка отклонена');
    }

    /**
     * Портфолио — список работ + зона загрузки
     */
    public function portfolio()
    {
        $author = auth()->user();
        $portfolios = Portfolio::where('user_id', $author->id)
            ->with('category')
            ->orderBy('order')
            ->get();

        $categories = Category::all();

        return view('author.portfolio', compact('portfolios', 'categories'));
    }

    /**
     * Загрузка нового материала (AJAX)
     */
    public function uploadPortfolio(Request $request)
    {
        $author = auth()->user();

        $validated = $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|mimes:jpg,jpeg,png,webp,mp4,mov|max:2048000', // 2 ГБ
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $maxOrder = Portfolio::where('user_id', $author->id)->max('order') ?? 0;
        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $path = $file->store('portfolios', 'public');
            $isVideo = str_starts_with($file->getMimeType(), 'video/');

            $portfolio = Portfolio::create([
                'user_id' => $author->id,
                'category_id' => $validated['category_id'] ?? null,
                'file_path' => $path,
                'media_type' => $isVideo ? 'video' : 'photo',
                'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'order' => ++$maxOrder,
            ]);

            $uploaded[] = [
                'id' => $portfolio->id,
                'url' => Storage::url($path),
                'type' => $portfolio->media_type,
            ];
        }

        return response()->json(['success' => true, 'items' => $uploaded]);
    }

    /**
     * Удаление работы из портфолио
     */
    public function deletePortfolio(Portfolio $portfolio)
    {
        abort_unless($portfolio->user_id === auth()->id(), 403);
        $portfolio->delete();
        return back()->with('success', 'Работа удалена');
    }

    /**
     * Мои услуги — CRUD
     */
    public function services()
    {
        $author = auth()->user();
        $services = Service::where('user_id', $author->id)
            ->with('category')
            ->get();

        $categories = Category::all();

        return view('author.services', compact('services', 'categories'));
    }

    /**
     * Сохранение новой услуги
     */
    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:photo,video,mixed',
            'price' => 'required|numeric|min:0',
            'duration_hours' => 'required|integer|min:1|max:24',
            'is_popular' => 'nullable|boolean',
        ]);

        Service::create(array_merge($validated, [
            'user_id' => auth()->id(),
            'is_popular' => $request->has('is_popular'),
        ]));

        return back()->with('success', 'Услуга добавлена');
    }

    /**
     * Обновление услуги
     */
    public function updateService(Request $request, Service $service)
    {
        abort_unless($service->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
            'type' => 'required|in:photo,video,mixed',
            'price' => 'required|numeric|min:0',
            'duration_hours' => 'required|integer|min:1|max:24',
        ]);

        $service->update($validated);

        return back()->with('success', 'Услуга обновлена');
    }

    /**
     * Удаление услуги
     */
    public function deleteService(Service $service)
    {
        abort_unless($service->user_id === auth()->id(), 403);
        $service->delete();
        return back()->with('success', 'Услуга удалена');
    }

    /**
     * Календарь занятости
     */
    public function calendar(Request $request)
    {
        $author = auth()->user();
        $month = $request->query('month', now()->format('Y-m'));

        $bookings = Booking::where('author_id', $author->id)
            ->whereBetween('booking_date', [
                $month . '-01',
                $month . '-31',
            ])
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->get()
            ->groupBy('booking_date');

        return view('author.calendar', compact('author', 'month', 'bookings'));
    }

    /**
     * Финансы — история выплат
     */
    public function finances()
    {
        $author = auth()->user();

        $bookings = Booking::where('author_id', $author->id)
            ->where('status', 'completed')
            ->with(['client', 'service'])
            ->orderByDesc('booking_date')
            ->get();

        $totalIncome = $bookings->sum('total_price');
        $commission = round($totalIncome * 0.10);
        $netIncome = $totalIncome - $commission;

        return view('author.finances', compact('bookings', 'totalIncome', 'commission', 'netIncome'));
    }

    /**
     * Настройки профиля
     */
    public function settings()
    {
        return view('author.settings');
    }

    /**
     * Обновление настроек
     */
    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'city' => 'nullable|string|max:100',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = 'storage/' . $path;
        }

        $user->update($validated);

        return back()->with('success', 'Профиль обновлён');
    }
}