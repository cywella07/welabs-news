<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'Technology',
                'slug' => 'technology',
                'description' => 'Latest technology news and updates',
                'color' => '#3B82F6',
            ],
            [
                'name' => 'Business',
                'slug' => 'business',
                'description' => 'Business and financial news',
                'color' => '#10B981',
            ],
            [
                'name' => 'Sports',
                'slug' => 'sports',
                'description' => 'Sports news and updates',
                'color' => '#F59E0B',
            ],
            [
                'name' => 'Health',
                'slug' => 'health',
                'description' => 'Health and medical news',
                'color' => '#EF4444',
            ],
            [
                'name' => 'Science',
                'slug' => 'science',
                'description' => 'Scientific discoveries and research',
                'color' => '#8B5CF6',
            ],
            [
                'name' => 'Entertainment',
                'slug' => 'entertainment',
                'description' => 'Entertainment and celebrity news',
                'color' => '#EC4899',
            ],
            [
                'name' => 'Politics',
                'slug' => 'politics',
                'description' => 'Political news and updates',
                'color' => '#6B7280',
            ],
            [
                'name' => 'World',
                'slug' => 'world',
                'description' => 'International news',
                'color' => '#059669',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
