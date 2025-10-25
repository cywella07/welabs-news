<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function csv(Request $request)
    {
        $query = Article::with(['source', 'categories'])->active();

        if ($search = $request->get('search')) {
            $query->search($search);
        }

        if ($category = $request->get('category')) {
            $query->byCategory($category);
        }

        if ($source = $request->get('source')) {
            $query->bySource($source);
        }

        if ($from = $request->get('from')) {
            $query->where('published_at', '>=', $from);
        }

        if ($to = $request->get('to')) {
            $query->where('published_at', '<=', $to);
        }

        $articles = $query->latest()->get();

        $filename = 'articles_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($articles) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Title',
                'Description',
                'Author',
                'Source',
                'Categories',
                'Published Date',
                'URL',
                'Reading Time (minutes)'
            ]);

            foreach ($articles as $article) {
                fputcsv($file, [
                    $article->title,
                    $article->description,
                    $article->author,
                    $article->source->name,
                    $article->categories->pluck('name')->join(', '),
                    $article->published_at->format('Y-m-d H:i:s'),
                    $article->url,
                    $article->reading_time
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function bookmarksCsv()
    {
        $articles = Auth::user()
            ->bookmarkedArticles()
            ->with(['source', 'categories'])
            ->latest()
            ->get();

        $filename = 'bookmarked_articles_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($articles) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Title',
                'Description',
                'Author',
                'Source',
                'Categories',
                'Published Date',
                'URL',
                'Bookmarked Date'
            ]);

            foreach ($articles as $article) {
                fputcsv($file, [
                    $article->title,
                    $article->description,
                    $article->author,
                    $article->source->name,
                    $article->categories->pluck('name')->join(', '),
                    $article->published_at->format('Y-m-d H:i:s'),
                    $article->url,
                    $article->pivot->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
