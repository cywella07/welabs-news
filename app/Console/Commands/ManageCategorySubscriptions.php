<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\User;
use Illuminate\Console\Command;

class ManageCategorySubscriptions extends Command
{
    protected $signature = 'subscriptions:manage
                            {action : subscribe|unsubscribe|list}
                            {--email=cywellacamson@gmail.com : User email}
                            {--category= : Category name or ID}';

    protected $description = 'Manage category subscriptions for users';

    public function handle()
    {
        $action = $this->argument('action');
        $email = $this->option('email');
        $categoryInput = $this->option('category');

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'News Subscriber', 'password' => bcrypt('password')]
        );

        switch ($action) {
            case 'subscribe':
                $this->subscribeToCategory($user, $categoryInput);
                break;
            case 'unsubscribe':
                $this->unsubscribeFromCategory($user, $categoryInput);
                break;
            case 'list':
                $this->listSubscriptions($user);
                break;
            default:
                $this->error('Invalid action. Use: subscribe, unsubscribe, or list');
        }
    }

    private function subscribeToCategory(User $user, ?string $categoryInput)
    {
        if (!$categoryInput) {
            $this->error('Please specify a category with --category=name');
            return;
        }

        $category = $this->findCategory($categoryInput);
        if (!$category) {
            $this->error("Category '{$categoryInput}' not found");
            return;
        }

        $user->subscribeToCategory($category);
        $this->info("Subscribed to category: {$category->name}");
    }

    private function unsubscribeFromCategory(User $user, ?string $categoryInput)
    {
        if (!$categoryInput) {
            $this->error('Please specify a category with --category=name');
            return;
        }

        $category = $this->findCategory($categoryInput);
        if (!$category) {
            $this->error("Category '{$categoryInput}' not found");
            return;
        }

        $user->unsubscribeFromCategory($category);
        $this->info("Unsubscribed from category: {$category->name}");
    }

    private function listSubscriptions(User $user)
    {
        $subscriptions = $user->subscribedCategories;

        if ($subscriptions->isEmpty()) {
            $this->info("No active subscriptions for {$user->email}");
            return;
        }

        $this->info("Active subscriptions for {$user->email}:");
        foreach ($subscriptions as $category) {
            $this->line("- {$category->name}");
        }
    }

    private function findCategory(string $input): ?Category
    {
        if (is_numeric($input)) {
            return Category::find($input);
        }

        return Category::where('name', 'like', "%{$input}%")->first();
    }
}
