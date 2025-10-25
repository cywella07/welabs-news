<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Console\Command;

class NotifyCategorySubscribers extends Command
{
    protected $signature = 'notify:category-subscribers
                            {--category= : Specific category to notify about}
                            {--article= : Specific article ID to notify about}
                            {--email=cywellacamson@gmail.com : Target email for testing}';

    protected $description = 'Send notifications to users subscribed to specific categories';

    public function handle()
    {
        $categoryName = $this->option('category');
        $articleId = $this->option('article');
        $targetEmail = $this->option('email');

        if ($articleId) {
            $this->notifyForSpecificArticle($articleId, $targetEmail);
        } elseif ($categoryName) {
            $this->notifyForCategory($categoryName, $targetEmail);
        } else {
            $this->notifyForRecentArticles($targetEmail);
        }
    }

    private function notifyForSpecificArticle(int $articleId, string $targetEmail)
    {
        $article = Article::with(['categories', 'source'])->find($articleId);

        if (!$article) {
            $this->error("Article with ID {$articleId} not found");
            return;
        }

        $this->info("Notifying subscribers for article: {$article->title}");
        $this->sendNotificationsForArticle($article, $targetEmail);
    }

    private function notifyForCategory(string $categoryName, string $targetEmail)
    {
        $category = Category::where('name', 'like', "%{$categoryName}%")->first();

        if (!$category) {
            $this->error("Category '{$categoryName}' not found");
            return;
        }

        $recentArticles = Article::with(['categories', 'source'])
            ->whereHas('categories', function($query) use ($category) {
                $query->where('categories.id', $category->id);
            })
            ->latest()
            ->limit(5)
            ->get();

        if ($recentArticles->isEmpty()) {
            $this->warn("No recent articles found for category: {$category->name}");
            return;
        }

        $this->info("Found {$recentArticles->count()} recent articles in category: {$category->name}");

        foreach ($recentArticles as $article) {
            $this->sendNotificationsForArticle($article, $targetEmail);
        }
    }

    private function notifyForRecentArticles(string $targetEmail)
    {
        $recentArticles = Article::with(['categories', 'source'])
            ->latest()
            ->limit(10)
            ->get();

        $this->info("Notifying for {$recentArticles->count()} recent articles");

        foreach ($recentArticles as $article) {
            $this->sendNotificationsForArticle($article, $targetEmail);
        }
    }

    private function sendNotificationsForArticle(Article $article, string $targetEmail)
    {
        $user = User::firstOrCreate(
            ['email' => $targetEmail],
            ['name' => 'News Subscriber', 'password' => bcrypt('password')]
        );

        $user->notify(new NewArticleNotification($article));

        $categories = $article->categories->pluck('name')->join(', ');
        $this->line("✓ Notified {$targetEmail} for: {$article->title} (Categories: {$categories})");
    }
}
