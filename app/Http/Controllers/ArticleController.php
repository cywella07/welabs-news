<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(Article $article)
    {
        $article->load(['source', 'categories']);

        $relatedArticles = Article::with(['source', 'categories'])
            ->active()
            ->where('id', '!=', $article->id)
            ->where(function ($query) use ($article) {
                $query->where('source_id', $article->source_id)
                      ->orWhereHas('categories', function ($q) use ($article) {
                          $q->whereIn('categories.id', $article->categories->pluck('id'));
                      });
            })
            ->latest()
            ->limit(4)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
