<?php

namespace Database\Seeders;

use App\Models\Source;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $sources = [
            [
                'name' => 'BBC News',
                'slug' => 'bbc-news',
                'url' => 'https://www.bbc.com/news',
                'description' => 'Breaking news and top stories from BBC News',
                'country' => 'gb',
                'language' => 'en',
            ],
            [
                'name' => 'CNN',
                'slug' => 'cnn',
                'url' => 'https://www.cnn.com',
                'description' => 'Breaking news and top stories from CNN',
                'country' => 'us',
                'language' => 'en',
            ],
            [
                'name' => 'Reuters',
                'slug' => 'reuters',
                'url' => 'https://www.reuters.com',
                'description' => 'International news and analysis from Reuters',
                'country' => 'us',
                'language' => 'en',
            ],
            [
                'name' => 'The Guardian',
                'slug' => 'the-guardian',
                'url' => 'https://www.theguardian.com',
                'description' => 'News, sport and opinion from The Guardian',
                'country' => 'gb',
                'language' => 'en',
            ],
            [
                'name' => 'TechCrunch',
                'slug' => 'techcrunch',
                'url' => 'https://techcrunch.com',
                'description' => 'Technology news and startup information',
                'country' => 'us',
                'language' => 'en',
            ],
            [
                'name' => 'The New York Times',
                'slug' => 'the-new-york-times',
                'url' => 'https://www.nytimes.com',
                'description' => 'Breaking news and analysis from The New York Times',
                'country' => 'us',
                'language' => 'en',
            ],
            [
                'name' => 'Associated Press',
                'slug' => 'associated-press',
                'url' => 'https://apnews.com',
                'description' => 'Breaking news and top stories from Associated Press',
                'country' => 'us',
                'language' => 'en',
            ],
            [
                'name' => 'Bloomberg',
                'slug' => 'bloomberg',
                'url' => 'https://www.bloomberg.com',
                'description' => 'Business and financial news from Bloomberg',
                'country' => 'us',
                'language' => 'en',
            ],
        ];

        foreach ($sources as $source) {
            Source::firstOrCreate(
                ['slug' => $source['slug']],
                $source
            );
        }
    }
}
