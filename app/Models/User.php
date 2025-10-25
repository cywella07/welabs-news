<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function bookmarks(): HasMany
    {
        return $this->hasMany(UserBookmark::class);
    }

    public function bookmarkedArticles()
    {
        return $this->belongsToMany(Article::class, 'user_bookmarks')
                    ->withTimestamps()
                    ->orderBy('user_bookmarks.created_at', 'desc');
    }

    public function hasBookmarked(Article $article): bool
    {
        return $this->bookmarks()->where('article_id', $article->id)->exists();
    }

    public function categorySubscriptions()
    {
        return $this->hasMany(CategorySubscription::class);
    }

    public function subscribedCategories()
    {
        return $this->belongsToMany(Category::class, 'category_subscriptions')
                    ->wherePivot('is_active', true)
                    ->withTimestamps();
    }

    public function subscribeToCategory(Category $category): void
    {
        $this->categorySubscriptions()->updateOrCreate(
            ['category_id' => $category->id],
            ['is_active' => true]
        );
    }

    public function unsubscribeFromCategory(Category $category): void
    {
        $this->categorySubscriptions()
            ->where('category_id', $category->id)
            ->update(['is_active' => false]);
    }

    public function isSubscribedToCategory(Category $category): bool
    {
        return $this->categorySubscriptions()
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->exists();
    }
}
