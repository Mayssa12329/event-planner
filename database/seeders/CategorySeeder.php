<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Music & Concerts',
                'slug' => 'music-concerts',
                'description' => 'Live music performances and concerts',
                'icon' => 'fa-music',
                'color' => '#ef4444',
            ],
            [
                'name' => 'Conferences',
                'slug' => 'conferences',
                'description' => 'Professional conferences and seminars',
                'icon' => 'fa-microphone',
                'color' => '#3b82f6',
            ],
            [
                'name' => 'Workshops',
                'slug' => 'workshops',
                'description' => 'Hands-on learning experiences',
                'icon' => 'fa-graduation-cap',
                'color' => '#10b981',
            ],
            [
                'name' => 'Sports',
                'slug' => 'sports',
                'description' => 'Sporting events and competitions',
                'icon' => 'fa-futbol',
                'color' => '#f59e0b',
            ],
            [
                'name' => 'Arts & Culture',
                'slug' => 'arts-culture',
                'description' => 'Art exhibitions and cultural events',
                'icon' => 'fa-palette',
                'color' => '#8b5cf6',
            ],
            [
                'name' => 'Food & Drink',
                'slug' => 'food-drink',
                'description' => 'Culinary experiences and food festivals',
                'icon' => 'fa-utensils',
                'color' => '#ec4899',
            ],
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Tech meetups and hackathons',
                'icon' => 'fa-laptop-code',
                'color' => '#6366f1',
            ],
            [
                'name' => 'Networking',
                'slug' => 'networking',
                'description' => 'Business networking events',
                'icon' => 'fa-handshake',
                'color' => '#06b6d4',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}