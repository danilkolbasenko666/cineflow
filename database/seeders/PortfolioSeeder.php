<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $authors = User::where('role', 'author')->get();

        $portfolios = [
            1 => [
                ['path' => 'portfolio/port-m.png', 'category' => 1, 'type' => 'photo'],
                ['path' => 'portfolio/port-m1.png', 'category' => 1, 'type' => 'photo'],
                ['path' => 'portfolio/port-m2.png', 'category' => 1, 'type' => 'photo'],
                ['path' => 'portfolio/port-m3.png', 'category' => 1, 'type' => 'photo'],
            ],
            2 => [
                ['path' => 'portfolio/port-v.png', 'category' => 2, 'type' => 'photo'],
                ['path' => 'portfolio/port-v1.png', 'category' => 2, 'type' => 'photo'],
                ['path' => 'portfolio/port-v2.png', 'category' => 2, 'type' => 'photo'],
                ['path' => 'portfolio/port-v3.png', 'category' => 2, 'type' => 'photo'],
            ],
            3 => [
                ['path' => 'portfolio/port-k.png', 'category' => 3, 'type' => 'photo'],
                ['path' => 'portfolio/port-k1.png', 'category' => 3, 'type' => 'photo'],
                ['path' => 'portfolio/port-k2.png', 'category' => 3, 'type' => 'photo'],
                ['path' => 'portfolio/port-k3.png', 'category' => 3, 'type' => 'photo'],
            ],
            4 => [
                ['path' => 'portfolio/port-b.png', 'category' => 4, 'type' => 'photo'],
                ['path' => 'portfolio/port-b1.png', 'category' => 4, 'type' => 'photo'],
                ['path' => 'portfolio/port-b2.png', 'category' => 4, 'type' => 'photo'],
                ['path' => 'portfolio/port-b3.png', 'category' => 4, 'type' => 'photo'],
            ],
            5 => [
                ['path' => 'portfolio/port-s.png', 'category' => 5, 'type' => 'photo'],
                ['path' => 'portfolio/port-s1.png', 'category' => 5, 'type' => 'photo'],
                ['path' => 'portfolio/port-s2.png', 'category' => 5, 'type' => 'photo'],
                ['path' => 'portfolio/port-s3.png', 'category' => 5, 'type' => 'photo'],
            ],
            6 => [
                ['path' => 'portfolio/port-l.png', 'category' => 6, 'type' => 'photo'],
                ['path' => 'portfolio/port-l1.png', 'category' => 6, 'type' => 'photo'],
                ['path' => 'portfolio/port-l2.png', 'category' => 6, 'type' => 'photo'],
                ['path' => 'portfolio/port-l3.png', 'category' => 6, 'type' => 'photo'],
            ],
        ];

        foreach ($authors as $author) {
            if (isset($portfolios[$author->id])) {
                foreach ($portfolios[$author->id] as $index => $item) {
                    Portfolio::create([
                        'user_id' => $author->id,
                        'category_id' => $item['category'],
                        'file_path' => $item['path'],
                        'media_type' => $item['type'],
                        'title' => "Работа #" . ($index + 1),
                        'order' => $index,
                    ]);
                }
            }
        }
    }
}