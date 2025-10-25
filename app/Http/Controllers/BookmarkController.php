<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $bookmarkedArticles = Auth::user()
            ->bookmarkedArticles()
            ->with(['source', 'categories'])
            ->paginate(12);

        return view('bookmarks.index', compact('bookmarkedArticles'));
    }

    public function toggle(Article $article)
    {
        $user = Auth::user();

        if ($user->hasBookmarked($article)) {
            $user->bookmarks()->where('article_id', $article->id)->delete();
            $bookmarked = false;
        } else {
            $user->bookmarks()->create(['article_id' => $article->id]);
            $bookmarked = true;
        }

        if (request()->expectsJson()) {
            return response()->json([
                'bookmarked' => $bookmarked,
                'message' => $bookmarked ? 'Article bookmarked' : 'Bookmark removed'
            ]);
        }

        return back()->with('success', $bookmarked ? 'Article bookmarked' : 'Bookmark removed');
    }

    public function destroy(Article $article)
    {
        Auth::user()->bookmarks()->where('article_id', $article->id)->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Bookmark removed']);
        }

        return back()->with('success', 'Bookmark removed');
    }
}
