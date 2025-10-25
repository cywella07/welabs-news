<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use App\Models\Source;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NewsApiService
{
    protected ?string $apiKey;
    protected string $baseUrl = 'https://newsapi.org/v2';
    protected int $rateLimit = 1000;
    protected int $requestsPerMinute = 5;

    public function __construct()
    {
        $this->apiKey = config('services.newsapi.key');
    }

    public function fetchArticles(array $params = []): array
    {
        $defaultParams = [
            'apiKey' => $this->apiKey,
            'pageSize' => 100,
            'sortBy' => 'publishedAt',
        ];

        $params = array_merge($defaultParams, $params);

        try {
            $response = Http::timeout(30)
                ->retry(3, 1000)
                ->get($this->baseUrl . '/everything', $params);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('NewsAPI request successful', [
                    'status' => $response->status(),
                    'total_results' => $data['totalResults'] ?? 0,
                    'articles_count' => count($data['articles'] ?? [])
                ]);

                return $data['articles'] ?? [];
            } else {
                Log::error('NewsAPI request failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return [];
            }
        } catch (\Exception $e) {
            Log::error('NewsAPI request exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return [];
        }
    }

    public function fetchByCategory(string $category, int $pageSize = 100): array
    {
        return $this->fetchArticles([
            'category' => $category,
            'pageSize' => $pageSize,
        ]);
    }

    public function fetchBySource(string $source, int $pageSize = 100): array
    {
        return $this->fetchArticles([
            'sources' => $source,
            'pageSize' => $pageSize,
        ]);
    }

    public function fetchByDateRange(string $from, string $to, int $pageSize = 100): array
    {
        return $this->fetchArticles([
            'from' => $from,
            'to' => $to,
            'pageSize' => $pageSize,
        ]);
    }

    public function getSources(array $params = []): array
    {
        $defaultParams = [
            'apiKey' => $this->apiKey,
        ];

        $params = array_merge($defaultParams, $params);

        try {
            $response = Http::timeout(30)
                ->retry(3, 1000)
                ->get($this->baseUrl . '/sources', $params);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('NewsAPI sources request successful', [
                    'status' => $response->status(),
                    'sources_count' => count($data['sources'] ?? [])
                ]);

                return $data['sources'] ?? [];
            } else {
                Log::error('NewsAPI sources request failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return [];
            }
        } catch (\Exception $e) {
            Log::error('NewsAPI sources request exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return [];
        }
    }

    public function processAndSaveArticles(array $articles): int
    {
        $savedCount = 0;

        foreach ($articles as $articleData) {
            try {
                $article = $this->createArticleFromApiData($articleData);
                if ($article) {
                    $savedCount++;
                }
            } catch (\Exception $e) {
                Log::error('Failed to save article', [
                    'article_title' => $articleData['title'] ?? 'Unknown',
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info('Articles processing completed', [
            'total_articles' => count($articles),
            'saved_count' => $savedCount
        ]);

        return $savedCount;
    }

    protected function createArticleFromApiData(array $data): ?Article
    {
        if (empty($data['title']) || empty($data['url'])) {
            return null;
        }

        if (Article::where('url', $data['url'])->exists()) {
            return null;
        }

        $source = $this->getOrCreateSource($data['source'] ?? []);

        $article = Article::create([
            'title' => $this->sanitizeText($data['title']),
            'description' => $this->sanitizeText($data['description'] ?? ''),
            'content' => $this->sanitizeText($data['content'] ?? ''),
            'author' => $this->sanitizeText($data['author'] ?? ''),
            'source_id' => $source->id,
            'url' => $data['url'],
            'image_url' => $data['urlToImage'] ?? null,
            'published_at' => $this->parsePublishedDate($data['publishedAt'] ?? null),
            'external_id' => $data['url'] ?? null,
            'metadata' => $data,
            'is_active' => true,
        ]);

        $this->assignCategories($article, $data);

        return $article;
    }

    protected function getOrCreateSource(array $sourceData): Source
    {
        if (empty($sourceData['name'])) {
            return Source::firstOrCreate(
                ['name' => 'Unknown Source'],
                [
                    'slug' => 'unknown-source',
                    'is_active' => true,
                ]
            );
        }

        $slug = Str::slug($sourceData['name']);

        return Source::firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $sourceData['name'],
                'url' => $sourceData['url'] ?? null,
                'description' => $sourceData['description'] ?? null,
                'country' => $sourceData['country'] ?? null,
                'language' => $sourceData['language'] ?? 'en',
                'is_active' => true,
            ]
        );
    }

    protected function assignCategories(Article $article, array $data): void
    {
        $categoryMappings = [
            'technology' => ['tech', 'technology', 'software', 'ai', 'artificial intelligence'],
            'business' => ['business', 'economy', 'finance', 'market', 'stock'],
            'sports' => ['sports', 'football', 'basketball', 'soccer', 'tennis'],
            'health' => ['health', 'medical', 'medicine', 'healthcare', 'covid'],
            'science' => ['science', 'research', 'study', 'discovery'],
            'entertainment' => ['entertainment', 'movie', 'music', 'celebrity', 'show'],
        ];

        $title = strtolower($article->title);
        $description = strtolower($article->description ?? '');

        foreach ($categoryMappings as $categoryName => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($title, $keyword) !== false || strpos($description, $keyword) !== false) {
                    $category = Category::firstOrCreate(
                        ['slug' => $categoryName],
                        [
                            'name' => ucfirst($categoryName),
                            'is_active' => true,
                        ]
                    );

                    $article->categories()->syncWithoutDetaching([$category->id]);
                    break;
                }
            }
        }
    }

    protected function sanitizeText(?string $text): ?string
    {
        if (empty($text)) {
            return null;
        }

        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');

        $text = preg_replace('/\s+/', ' ', $text);

        return trim($text);
    }

    protected function parsePublishedDate(?string $dateString): ?\DateTime
    {
        if (empty($dateString)) {
            return now();
        }

        try {
            return new \DateTime($dateString);
        } catch (\Exception $e) {
            Log::warning('Failed to parse published date', [
                'date_string' => $dateString,
                'error' => $e->getMessage()
            ]);
            return now();
        }
    }

    public function checkRateLimit(): bool
    {
        return true;
    }
}
