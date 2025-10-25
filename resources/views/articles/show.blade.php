@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="flex items-center text-sm text-gray-500 mb-4">
            <span>{{ $article->source->name }}</span>
            <span class="mx-2">•</span>
            <span>{{ $article->published_at->format('M j, Y') }}</span>
            <span class="mx-2">•</span>
            <span>{{ $article->reading_time }} min read</span>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $article->title }}</h1>

        @if($article->author)
            <p class="text-lg text-gray-600 mb-4">By {{ $article->author }}</p>
        @endif

        <div class="flex items-center justify-between">
            <div class="flex flex-wrap gap-2">
                @foreach($article->categories as $category)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                        {{ $category->name }}
                    </span>
                @endforeach
            </div>

            @auth
                <button onclick="toggleBookmark({{ $article->id }})"
                        class="flex items-center space-x-2 px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 transition-colors"
                        id="bookmark-{{ $article->id }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                    </svg>
                    <span id="bookmark-text-{{ $article->id }}">Bookmark</span>
                </button>
            @endauth
        </div>
    </div>

    @if($article->image_url)
        <div class="mb-8">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-64 md:h-96 object-cover rounded-lg">
        </div>
    @endif

    <div class="prose prose-lg max-w-none">
        @if($article->description)
            <div class="text-xl text-gray-600 mb-6 font-medium">
                {{ $article->description }}
            </div>
        @endif

        @if($article->content)
            <div class="text-gray-800 leading-relaxed">
                {!! nl2br(e($article->content)) !!}
            </div>
        @else
            <div class="text-center py-12">
                <p class="text-gray-500 mb-4">This article doesn't have full content available.</p>
                <a href="{{ $article->url }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                    Read Full Article
                    <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                </a>
            </div>
        @endif
    </div>

    <div class="mt-12 pt-8 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500">Source:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $article->source->name }}</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500">Published:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $article->published_at->format('F j, Y \a\t g:i A') }}</span>
                </div>
            </div>

            <a href="{{ $article->url }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-md hover:bg-indigo-100 transition-colors">
                View Original
                <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
        </div>
    </div>

    @if($relatedArticles->count() > 0)
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Related Articles</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($relatedArticles as $relatedArticle)
                    <div class="bg-white rounded-lg shadow-sm border overflow-hidden hover:shadow-md transition-shadow">
                        @if($relatedArticle->image_url)
                            <img src="{{ $relatedArticle->image_url }}" alt="{{ $relatedArticle->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span>{{ $relatedArticle->source->name }}</span>
                                <span class="mx-2">•</span>
                                <span>{{ $relatedArticle->published_at->format('M j, Y') }}</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                                <a href="{{ route('articles.show', $relatedArticle) }}" class="hover:text-indigo-600">
                                    {{ $relatedArticle->title }}
                                </a>
                            </h3>
                            <p class="text-gray-600 text-sm line-clamp-3">{{ $relatedArticle->excerpt }}</p>
                            <div class="flex items-center justify-between mt-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($relatedArticle->categories->take(2) as $category)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                            {{ $category->name }}
                                        </span>
                                    @endforeach
                                </div>
                                @auth
                                    <button onclick="toggleBookmark({{ $relatedArticle->id }})"
                                            class="text-gray-400 hover:text-indigo-600 transition-colors"
                                            id="bookmark-{{ $relatedArticle->id }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
</div>

@auth
<script>
function toggleBookmark(articleId) {
    fetch(`/bookmarks/toggle/${articleId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        const button = document.getElementById(`bookmark-${articleId}`);
        const text = document.getElementById(`bookmark-text-${articleId}`);

        if (data.bookmarked) {
            button.classList.add('text-indigo-600', 'bg-indigo-100');
            button.classList.remove('text-gray-700', 'bg-gray-100');
            if (text) text.textContent = 'Bookmarked';
        } else {
            button.classList.remove('text-indigo-600', 'bg-indigo-100');
            button.classList.add('text-gray-700', 'bg-gray-100');
            if (text) text.textContent = 'Bookmark';
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endauth
@endsection
