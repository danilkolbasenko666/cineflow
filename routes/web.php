<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\AuthorDashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* ============================================================
   ПУБЛИЧНЫЕ МАРШРУТЫ
   ============================================================ */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/author/{author}', [AuthorController::class, 'show'])->name('authors.show');
Route::middleware('auth')->post('/author/{author}/favorite', [AuthorController::class, 'toggleFavorite'])->name('authors.favorite');
Route::get('/set-city/{city}', function ($city) {
    session(['selected_city' => $city]);
    return redirect()->back();
})->name('set.city');

/* ============================================================
   АУТЕНТИФИКАЦИЯ
   ============================================================ */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    Route::middleware(['auth', 'role:client'])->post('/switch-to-author', [AuthController::class, 'switchToAuthor'])->name('authors.switch');

/* ============================================================
   БРОНИРОВАНИЕ (только авторизованные клиенты)
   ============================================================ */
Route::middleware(['auth', 'role:client'])->prefix('booking')->name('bookings.')->group(function () {
    Route::get('/{author}', [BookingController::class, 'create'])->name('create');
    Route::get('/{author}/availability', [BookingController::class, 'availability'])->name('availability');
    Route::post('/{author}', [BookingController::class, 'store'])->name('store');
    Route::get('/success/{booking}', [BookingController::class, 'success'])->name('success');
});

/* ============================================================
   ЛИЧНЫЙ КАБИНЕТ КЛИЕНТА
   ============================================================ */
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/', [ClientDashboardController::class, 'orders'])->name('dashboard');
    Route::get('/orders', [ClientDashboardController::class, 'orders'])->name('orders');

    // Избранное
    Route::get('/favorites', [ClientDashboardController::class, 'favorites'])->name('favorites');
    Route::post('/favorites/{authorId}', [ClientDashboardController::class, 'addFavorite'])->name('favorites.add');
    Route::delete('/favorites/{authorId}', [ClientDashboardController::class, 'removeFavorite'])->name('favorites.remove');

    // Отзывы
    Route::get('/reviews', [ClientDashboardController::class, 'reviews'])->name('reviews');
    Route::post('/reviews', [ClientDashboardController::class, 'storeReview'])->name('reviews.store');

    // Настройки
    Route::get('/settings', [ClientDashboardController::class, 'settings'])->name('settings');
    Route::patch('/settings', [ClientDashboardController::class, 'updateSettings'])->name('settings.update');
});

/* ============================================================
   КАБИНЕТ АВТОРА (Author Studio)
   ============================================================ */
Route::middleware(['auth', 'role:author'])->prefix('author-studio')->name('author.')->group(function () {
    // Обзор
    Route::get('/', [AuthorDashboardController::class, 'index'])->name('dashboard');

    // Заявки
    Route::get('/bookings', [AuthorDashboardController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{booking}/confirm', [AuthorDashboardController::class, 'confirmBooking'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/cancel', [AuthorDashboardController::class, 'cancelBooking'])->name('bookings.cancel');

    // Портфолио
    Route::get('/portfolio', [AuthorDashboardController::class, 'portfolio'])->name('portfolio');
    Route::post('/portfolio/upload', [AuthorDashboardController::class, 'uploadPortfolio'])->name('portfolio.upload');
    Route::delete('/portfolio/{portfolio}', [AuthorDashboardController::class, 'deletePortfolio'])->name('portfolio.delete');

    // Услуги
    Route::get('/services', [AuthorDashboardController::class, 'services'])->name('services');
    Route::post('/services', [AuthorDashboardController::class, 'storeService'])->name('services.store');
    Route::patch('/services/{service}', [AuthorDashboardController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [AuthorDashboardController::class, 'deleteService'])->name('services.delete');

    // Календарь
    Route::get('/calendar', [AuthorDashboardController::class, 'calendar'])->name('calendar');

    // Финансы
    Route::get('/finances', [AuthorDashboardController::class, 'finances'])->name('finances');

    // Настройки
    Route::get('/settings', [AuthorDashboardController::class, 'settings'])->name('settings');
    Route::patch('/settings', [AuthorDashboardController::class, 'updateSettings'])->name('settings.update');
});

/* ============================================================
   АДМИН-ПАНЕЛЬ (Control Room)
   ============================================================ */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/moderation', [AdminController::class, 'moderation'])->name('moderation');
    Route::post('/authors/{author}/verify', [AdminController::class, 'verifyAuthor'])->name('authors.verify');
    Route::post('/authors/{author}/reject', [AdminController::class, 'rejectAuthor'])->name('authors.reject');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUserActive'])->name('users.toggle');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::delete('/reviews/{review}', [AdminController::class, 'deleteReview'])->name('reviews.delete');
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::patch('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});

/* ============================================================
   РЕДИРЕКТ /dashboard ПО РОЛИ
   ============================================================ */
Route::middleware('auth')->get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'manager' => redirect()->route('manager.dashboard'),
        'author'  => redirect()->route('author.dashboard'),
        default   => redirect()->route('client.dashboard'),
    };
})->name('dashboard');

/* ============================================================
   ЗАГЛУШКА: Менеджер (в разработке)
   ============================================================ */
Route::middleware(['auth', 'role:manager'])->get('/manager', fn() => 'Кабинет менеджера (в разработке)')->name('manager.dashboard');