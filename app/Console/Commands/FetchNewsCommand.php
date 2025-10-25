<?php

namespace App\Console\Commands;

use App\Services\NewsApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class FetchNewsCommand extends Command
{
    protected $signature = 'news:fetch
                            {--category= : Category to fetch (technology, business, sports, health, science, entertainment)}
                            {--source= : Specific source to fetch from}
                            {--from= : Start date (YYYY-MM-DD)}
                            {--to= : End date (YYYY-MM-DD)}
                            {--limit=100 : Number of articles to fetch}
                            {--q= : Search query}
                            {--country= : Country code (us, gb, etc.)}
                            {--language=en : Language code}';

    protected $description = 'Fetch news articles from NewsAPI and save to database';

    protected NewsApiService $newsApiService;

    public function __construct(NewsApiService $newsApiService)
    {
        parent::__construct();
        $this->newsApiService = $newsApiService;
    }

    public function handle()
    {
        $this->info('Starting news fetch process...');

        if (empty(config('services.newsapi.key'))) {
            $this->error('NewsAPI key is not configured. Please set NEWSAPI_KEY in your .env file.');
            return Command::FAILURE;
        }

        try {
            $params = $this->buildApiParams();

            $this->info('Fetching articles with parameters: ' . json_encode($params));

            $articles = $this->newsApiService->fetchArticles($params);

            if (empty($articles)) {
                $this->warn('No articles found with the given parameters.');
                return Command::SUCCESS;
            }

            $this->info('Found ' . count($articles) . ' articles. Processing...');

            $savedCount = $this->newsApiService->processAndSaveArticles($articles);

            $this->info("Successfully saved {$savedCount} articles to database.");

            Log::info('News fetch command completed', [
                'parameters' => $params,
                'articles_found' => count($articles),
                'articles_saved' => $savedCount,
            ]);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('An error occurred: ' . $e->getMessage());
            Log::error('News fetch command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Command::FAILURE;
        }
    }

    protected function buildApiParams(): array
    {
        $params = [];

        if ($category = $this->option('category')) {
            $params['category'] = $category;
        }

        if ($source = $this->option('source')) {
            $params['sources'] = $source;
        }

        if ($from = $this->option('from')) {
            $params['from'] = $from;
        }

        if ($to = $this->option('to')) {
            $params['to'] = $to;
        }

        if ($query = $this->option('q')) {
            $params['q'] = $query;
        }

        if ($country = $this->option('country')) {
            $params['country'] = $country;
        }

        if ($language = $this->option('language')) {
            $params['language'] = $language;
        }

        $limit = (int) $this->option('limit');
        if ($limit > 0 && $limit <= 100) {
            $params['pageSize'] = $limit;
        }

        return $params;
    }
}
