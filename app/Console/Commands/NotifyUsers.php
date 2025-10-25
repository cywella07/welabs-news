<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Console\Command;

class NotifyUsers extends Command
{
    protected $signature = 'notify:users {--email=cywellacamson@gmail.com}';
    protected $description = 'Send notifications to users about new articles';

    public function handle()
    {
        $email = $this->option('email');

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'News Subscriber', 'password' => bcrypt('password')]
        );

        $latestArticle = Article::latest()->first();

        if ($latestArticle) {
            $user->notify(new NewArticleNotification($latestArticle));
            $this->info("Notification sent to {$email} for article: {$latestArticle->title}");
        } else {
            $this->warn('No articles found to notify about');
        }
    }
}
