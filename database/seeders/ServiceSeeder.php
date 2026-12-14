<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $authors = User::where('role', 'author')->get();

        $services = [
            1 => [
                ['title' => 'Киноистория', 'description' => '2 часа · кинематографичный фильм · цветокоррекция', 'price' => 18000, 'type' => 'video', 'duration' => 2],
                ['title' => 'Фото + Фильм', 'description' => '3 часа · 90 фото + фильм 2 мин · монтаж', 'price' => 24000, 'type' => 'mixed', 'duration' => 3, 'popular' => true],
                ['title' => 'Короткий метр', 'description' => 'Полноценный короткометражный фильм до 5 минут', 'price' => 45000, 'type' => 'video', 'duration' => 5],
            ],
            2 => [
                ['title' => 'Свадебный день', 'description' => '8 часов · 300 фото · ретушь', 'price' => 65000, 'type' => 'photo', 'duration' => 8],
                ['title' => 'Love Story', 'description' => '2 часа · 60 фото · помощь с образом', 'price' => 18000, 'type' => 'photo', 'duration' => 2],
                ['title' => 'Свадьба + Фильм', 'description' => 'Полный день · фото + свадебный фильм', 'price' => 95000, 'type' => 'mixed', 'duration' => 10, 'popular' => true],
            ],
            3 => [
                ['title' => 'Рекламный ролик', 'description' => 'Съёмка + монтаж · до 60 секунд', 'price' => 35000, 'type' => 'video', 'duration' => 4],
                ['title' => 'Короткометражка', 'description' => 'Сценарий + съёмка + постпродакшн', 'price' => 80000, 'type' => 'video', 'duration' => 8],
                ['title' => 'Промо-видео', 'description' => 'Имиджевое видео для бренда', 'price' => 55000, 'type' => 'video', 'duration' => 6, 'popular' => true],
            ],
            4 => [
                ['title' => 'Предметная съёмка', 'description' => '10 фото · белый фон · ретушь', 'price' => 8000, 'type' => 'photo', 'duration' => 2],
                ['title' => 'Каталог товаров', 'description' => '30 фото · разные ракурсы · обработка', 'price' => 15000, 'type' => 'photo', 'duration' => 4],
                ['title' => 'Имиджевая съёмка', 'description' => 'Креативная предметка для бренда', 'price' => 25000, 'type' => 'photo', 'duration' => 3, 'popular' => true],
            ],
            5 => [
                ['title' => 'Рилс / Reels', 'description' => '1 видео до 60 сек · монтаж · музыка', 'price' => 12000, 'type' => 'video', 'duration' => 2],
                ['title' => 'Видеопортрет', 'description' => '2 часа · фильм до 90 секунд', 'price' => 18000, 'type' => 'video', 'duration' => 2],
                ['title' => 'Fashion-видео', 'description' => 'Съёмка + монтаж · до 2 минут', 'price' => 30000, 'type' => 'video', 'duration' => 3, 'popular' => true],
            ],
            6 => [
                ['title' => 'Портретная съёмка', 'description' => '1 час · 30 фото · ретушь', 'price' => 12000, 'type' => 'photo', 'duration' => 1],
                ['title' => 'Fashion-портрет', 'description' => '2 часа · 60 фото · помощь стилиста', 'price' => 20000, 'type' => 'photo', 'duration' => 2],
                ['title' => 'Бизнес-портрет', 'description' => 'Деловой портрет для LinkedIn/резюме', 'price' => 15000, 'type' => 'photo', 'duration' => 1.5, 'popular' => true],
            ],
        ];

        foreach ($authors as $author) {
            if (isset($services[$author->id])) {
                foreach ($services[$author->id] as $service) {
                    Service::create([
                        'user_id' => $author->id,
                        'category_id' => $author->id, 
                        'title' => $service['title'],
                        'description' => $service['description'],
                        'type' => $service['type'],
                        'price' => $service['price'],
                        'duration_hours' => $service['duration'],
                        'is_popular' => $service['popular'] ?? false,
                    ]);
                }
            }
        }
    }
}