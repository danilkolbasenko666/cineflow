<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Дашборд — метрики и графики
     */
    public function dashboard()
    {
        $metrics = [
            'revenue'         => Booking::where('status', 'completed')->sum('total_price'),
            'commission'      => round(Booking::where('status', 'completed')->sum('total_price') * 0.10),
            'orders'          => Booking::count(),
            'active_authors'  => User::where('role', 'author')->where('is_verified', true)->count(),
            'pending_authors' => User::where('role', 'author')->where('is_verified', false)->count(),
            'users'           => User::count(),
            'reviews'         => Review::count(),
            'categories'      => Category::count(),
        ];

        $pendingAuthors = User::where('role', 'author')
            ->where('is_verified', false)
            ->with(['services', 'portfolios'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('metrics', 'pendingAuthors'));
    }

    /**
     * Модерация авторов
     */
    public function moderation()
    {
        $pendingAuthors = User::where('role', 'author')
            ->where('is_verified', false)
            ->with(['services', 'portfolios'])
            ->latest()
            ->paginate(10);

        return view('admin.moderation', compact('pendingAuthors'));
    }

    public function verifyAuthor(User $author)
    {
        abort_unless($author->role === 'author', 403);
        $author->update(['is_verified' => true]);
        return back()->with('success', "Автор {$author->name} верифицирован");
    }

    public function rejectAuthor(User $author)
    {
        abort_unless($author->role === 'author', 403);
        $author->update(['is_verified' => false]);
        return back()->with('success', "Автор {$author->name} отклонён");
    }

    /**
     * Пользователи
     */
    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('verified')) {
            $query->where('is_verified', $request->verified === '1');
        }

        $users = $query->orderByDesc('created_at')->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $validated = $request->validate(['role' => 'required|in:client,author,manager,admin']);
        $user->update($validated);
        return back()->with('success', "Роль пользователя {$user->name} изменена на {$validated['role']}");
    }

    public function toggleUserActive(User $user)
    {
        // Защита от блокировки самого себя
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Нельзя заблокировать собственную учётную запись');
        }
        $user->update(['is_active' => !($user->is_active ?? true)]);
        return back()->with('success', "Пользователь {$user->name} " . ($user->is_active ? 'активирован' : 'заблокирован'));
    }

    /**
     * Заказы
     */
    public function orders(Request $request)
    {
        $query = Booking::with(['client', 'author', 'service']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->orderByDesc('created_at')->paginate(20);

        return view('admin.orders', compact('bookings'));
    }

    /**
     * Отзывы
     */
    public function reviews()
    {
        $reviews = Review::with(['client', 'author', 'booking.service'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.reviews', compact('reviews'));
    }

    public function deleteReview(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Отзыв удалён');
    }

    /**
     * Категории
     */
    public function categories()
    {
        $categories = Category::withCount(['services', 'portfolios'])->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'slug' => 'required|string|max:100|unique:categories,slug|alpha_dash',
            'icon' => 'nullable|string|max:10',
        ]);
        Category::create($validated);
        return back()->with('success', 'Категория добавлена');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Категория удалена');
    }

    /**
     * Настройки (комиссия)
     */
    public function settings()
    {
        // Комиссия хранится в config или в БД — для простоты используем config
        $commission = config('app.commission', 10);
        return view('admin.settings', compact('commission'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'commission' => 'required|numeric|min:0|max:50',
        ]);

        // Сохраняем в .env или config
        file_put_contents(config_path('app.php'), preg_replace(
            "/'commission' => [0-9.]+/",
            "'commission' => {$validated['commission']}",
            file_get_contents(config_path('app.php'))
        ));

        return back()->with('success', 'Настройки сохранены');
    }
}