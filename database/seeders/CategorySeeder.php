<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Кинематограф', 'slug' => 'cinematic', 'icon' => '🎞️'],
            ['name' => 'Свадьба', 'slug' => 'wedding', 'icon' => '💍'],
            ['name' => 'Кино и реклама', 'slug' => 'cinema', 'icon' => '🎬'],
            ['name' => 'Предметная', 'slug' => 'product', 'icon' => '📦'],
            ['name' => 'Видеограф', 'slug' => 'videographer', 'icon' => '🎥'],
            ['name' => 'Портрет', 'slug' => 'portrait', 'icon' => '👤'],
            ['name' => 'Fashion', 'slug' => 'fashion', 'icon' => '👗'],
            ['name' => 'Love Story', 'slug' => 'love-story', 'icon' => '❤️'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}