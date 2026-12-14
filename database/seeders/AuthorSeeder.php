<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Александр Морозов',
                'email' => 'morozov@cineflow.ru',
                'city' => 'Москва',
                'avatar' => 'authors/author-morozov.png',
                'bio' => 'Снимаю не идеальные позы, а настоящие чувства. Кинематографичные истории о вас — с теплом и вниманием к деталям.',
                'is_verified' => true,
            ],
            [
                'name' => 'Мария Волкова',
                'email' => 'volkova@cineflow.ru',
                'city' => 'Москва',
                'avatar' => 'authors/author-volkova.png',
                'bio' => 'Свадебный фотограф. Ловлю самые трогательные моменты вашего дня.',
                'is_verified' => true,
            ],
            [
                'name' => 'Даниил Ким',
                'email' => 'kim@cineflow.ru',
                'city' => 'Москва',
                'avatar' => 'authors/author-kim.png',
                'bio' => 'Кинематограф и реклама. Создаю визуальные миры.',
                'is_verified' => true,
            ],
            [
                'name' => 'Анастасия Белова',
                'email' => 'belova@cineflow.ru',
                'city' => 'Москва',
                'avatar' => 'authors/author-belova.png',
                'bio' => 'Предметная съёмка. Эстетика в каждом кадре.',
                'is_verified' => true,
            ],
            [
                'name' => 'Артём Соколов',
                'email' => 'sokolov@cineflow.ru',
                'city' => 'Москва',
                'avatar' => 'authors/author-sokolov.png',
                'bio' => 'Видеограф. Снимаю рилс, fashion и lifestyle.',
                'is_verified' => true,
            ],
            [
                'name' => 'Елена Лис',
                'email' => 'lis@cineflow.ru',
                'city' => 'Москва',
                'avatar' => 'authors/author-lis.png',
                'bio' => 'Портретный фотограф. Искренние истории через объектив.',
                'is_verified' => true,
            ],
        ];

        foreach ($authors as $data) {
            User::create(array_merge($data, [
                'password' => Hash::make('password'),
                'role' => 'author',
                'email_verified_at' => now(),
            ]));
        }
    }
}