<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\User;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $type     = $request->query('type');
        $minPrice = $request->query('min_price', 0);
        $maxPrice = $request->query('max_price', 100000);
        $rating   = $request->query('rating');
        $sort     = $request->query('sort', 'popular');

        // Город: сначала из запроса, потом из сессии, потом по умолчанию
        $city = $request->query('city') ?? session('selected_city', 'Москва');

        // Сохраняем выбранный город в сессию (чтобы шапка показывала актуальный)
        if ($request->has('city')) {
            session(['selected_city' => $city]);
        }

        // Базовый запрос: только авторы, с подгрузкой связей
        $query = User::where('role', 'author')
            ->with(['services' => fn($q) => $q->orderBy('price'), 'portfolios'])
            ->withCount([
                'reviews',
                'authorBookings as completed_count' => fn($q) => $q->where('status', 'completed')
            ])
            ->withAvg('reviews', 'rating');

        // Фильтр по типу съёмки
        if ($type && $type !== 'mixed') {
            $query->whereHas('services', fn($q) => $q->where('type', $type));
        } elseif ($type === 'mixed') {
            $query->whereHas('services', fn($q) => $q->where('type', 'mixed'));
        }

        // Фильтр по городу
        if ($city) {
            $query->where('city', $city);
        }

        // Фильтр по бюджету (через диапазон цен услуг)
        $query->whereHas('services', function ($q) use ($minPrice, $maxPrice) {
            $q->whereBetween('price', [$minPrice, $maxPrice]);
        });

        // Фильтр по рейтингу
        if ($rating) {
            $query->having('reviews_avg_rating', '>=', $rating);
        }

        // Сортировка
        switch ($sort) {
            case 'price_asc':
                $query->withMin('services', 'price')->orderBy('services_min_price');
                break;
            case 'price_desc':
                $query->withMax('services', 'price')->orderByDesc('services_max_price');
                break;
            case 'rating':
                $query->orderByDesc('reviews_avg_rating');
                break;
            default: // popular — по количеству завершённых съёмок
                $query->orderByDesc('completed_count');
        }

        // Пагинация по 6 авторов на страницу
        $authors = $query->paginate(6);

        return view('catalog.index', [
            'authors'      => $authors,
            'categories'   => Category::all(),
            'cities'       => City::all(),
            'selectedCity' => $city,
            'filters'      => $request->query(),
        ]);
    }
}