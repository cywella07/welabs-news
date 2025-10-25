<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Source;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index(Request $request)
    {
        $query = Article::with(['source', 'categories'])
            ->active()
            ->latest();


        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($category = $request->get('category')) {
            $query->whereHas('categories', function($q) use ($category) {
                $q->where('categories.id', $category);
            });
        }

        if ($source = $request->get('source')) {
            $query->where('source_id', $source);
        }

        if ($from = $request->get('from')) {
            $query->where('published_at', '>=', $from);
        }

        if ($to = $request->get('to')) {
            $query->where('published_at', '<=', $to);
        }

        $articles = $query->paginate(12);
        $featuredArticles = Article::with(['source', 'categories'])
            ->active()
            ->featured()
            ->latest()
            ->limit(3)
            ->get();

        $categories = Category::active()->get();
        $sources = Source::active()->get();

        $bookmarkedArticleIds = auth()->check() ? auth()->user()->bookmarks()->pluck('article_id')->toArray() : [];

        return view('home', compact('articles', 'featuredArticles', 'categories', 'sources', 'bookmarkedArticleIds'));
    }
}
