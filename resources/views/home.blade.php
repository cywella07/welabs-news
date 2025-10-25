@extends('layouts.app')

@section('title', 'Latest News')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Latest News</h1>
        <p class="text-xl text-gray-600">Stay updated with the latest news from around the world</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border p-6 mb-8">
        <form method="GET" action="{{ route('home') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           placeholder="Search articles..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category" id="category" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="source" class="block text-sm font-medium text-gray-700 mb-1">Source</label>
                    <select name="source" id="source" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="">All Sources</option>
                        @foreach($sources as $source)
                            <option value="{{ $source->id }}" {{ request('source') == $source->id ? 'selected' : '' }}>
                                {{ $source->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="from" class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                    <input type="date" name="from" id="from" value="{{ request('from') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="to" class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                    <input type="date" name="to" id="to" value="{{ request('to') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('home') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200">
                    Clear Filters
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                    Apply Filters
                </button>
            </div>
        </form>
    </div>

    @if($featuredArticles->count() > 0)
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Featured Articles</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($featuredArticles as $article)
                    <div class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow">
                        @if($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span>{{ $article->source->name }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $article->published_at->format('M j, Y') }}</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                                <a href="{{ route('articles.show', $article) }}" class="hover:text-indigo-600">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="text-gray-600 text-sm line-clamp-3">{{ $article->excerpt }}</p>
                            <div class="flex items-center justify-between mt-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($article->categories->take(2) as $category)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ $category->name }}
                                        </span>
                                    @endforeach
                                </div>
                                @auth
                                    <button onclick="toggleBookmark({{ $article->id }})"
                                            class="transition-colors {{ in_array($article->id, $bookmarkedArticleIds) ? 'text-indigo-600' : 'text-gray-400 hover:text-indigo-600' }}"
                                            id="bookmark-{{ $article->id }}"
                                            title="{{ in_array($article->id, $bookmarkedArticleIds) ? 'Remove bookmark' : 'Add bookmark' }}">
                                        <svg class="w-5 h-5" fill="{{ in_array($article->id, $bookmarkedArticleIds) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                        </svg>
                                    </button>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-6">All Articles</h2>

        @if($articles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($articles as $article)
                    <div class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow">
                        @if($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span>{{ $article->source->name }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $article->published_at->format('M j, Y') }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $article->reading_time }} min read</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                                <a href="{{ route('articles.show', $article) }}" class="hover:text-indigo-600">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="text-gray-600 text-sm line-clamp-3">{{ $article->excerpt }}</p>
                            <div class="flex items-center justify-between mt-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($article->categories->take(2) as $category)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ $category->name }}
                                        </span>
                                    @endforeach
                                </div>
                                @auth
                                    <button onclick="toggleBookmark({{ $article->id }})"
                                            class="transition-colors {{ in_array($article->id, $bookmarkedArticleIds) ? 'text-indigo-600' : 'text-gray-400 hover:text-indigo-600' }}"
                                            id="bookmark-{{ $article->id }}"
                                            title="{{ in_array($article->id, $bookmarkedArticleIds) ? 'Remove bookmark' : 'Add bookmark' }}">
                                        <svg class="w-5 h-5" fill="{{ in_array($article->id, $bookmarkedArticleIds) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                                        </svg>
                                    </button>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No articles found</h3>
                <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria.</p>
            </div>
        @endif
    </div>
</div>

@auth
<script>
function toggleBookmark(articleId) {
    const button = document.getElementById(`bookmark-${articleId}`);
    const svg = button.querySelector('svg');

    button.disabled = true;
    button.style.opacity = '0.6';

    fetch(`/bookmarks/toggle/${articleId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Bookmark response:', data);

        if (data.bookmarked) {
            button.classList.remove('text-gray-400', 'hover:text-indigo-600');
            button.classList.add('text-indigo-600');
            svg.setAttribute('fill', 'currentColor');
            button.setAttribute('title', 'Remove bookmark');
        } else {
            button.classList.remove('text-indigo-600');
            button.classList.add('text-gray-400', 'hover:text-indigo-600');
            svg.setAttribute('fill', 'none');
            button.setAttribute('title', 'Add bookmark');
        }
    })
    .catch(error => {
        console.error('Bookmark toggle error:', error);
        alert('Error toggling bookmark. Please try again.');
    })
    .finally(() => {
        button.disabled = false;
        button.style.opacity = '1';
    });
}
</script>
@endauth
@endsection
