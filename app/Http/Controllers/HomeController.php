<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $cities = City::all();

        // Город из сессии (по умолчанию Москва)
        $selectedCity = session('selected_city', 'Москва');

        $topAuthors = User::where('role', 'author')
            ->where('is_verified', true)
            ->when($selectedCity, function ($query) use ($selectedCity) {
                $query->where('city', $selectedCity);
            })
            ->with(['services' => fn($q) => $q->orderBy('price')])
            ->with('portfolios')
            ->withCount([
                'reviews',
                'authorBookings as completed_count' => fn($q) => $q->where('status', 'completed')
            ])
            ->withAvg('reviews', 'rating')
            ->take(3)
            ->get();

        return view('home', compact('categories', 'topAuthors', 'cities', 'selectedCity'));
    }
}