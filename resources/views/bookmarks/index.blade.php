@extends('layouts.app')

@section('title', 'My Bookmarks')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Bookmarks</h1>
        <p class="text-gray-600 mt-2">Articles you've saved for later reading</p>
    </div>

    @if($bookmarkedArticles->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($bookmarkedArticles as $article)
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
                        <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ $article->excerpt }}</p>

                        <div class="flex items-center justify-between">
                            <div class="flex flex-wrap gap-1">
                                @foreach($article->categories->take(2) as $category)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ $category->name }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="flex items-center space-x-2">
                                <button onclick="removeBookmark({{ $article->id }})"
                                        class="text-red-400 hover:text-red-600 transition-colors"
                                        title="Remove bookmark">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $bookmarkedArticles->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No bookmarks yet</h3>
            <p class="mt-1 text-sm text-gray-500">Start bookmarking articles to see them here.</p>
            <div class="mt-6">
                <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                    Browse Articles
                </a>
            </div>
        </div>
    @endif
</div>

<script>
function removeBookmark(articleId) {
    if (confirm('Are you sure you want to remove this bookmark?')) {
        fetch(`/bookmarks/${articleId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            // Remove the article card from the DOM
            const articleCard = document.querySelector(`[data-article-id="${articleId}"]`);
            if (articleCard) {
                articleCard.remove();
            }

            // Show success message
            const successMessage = document.createElement('div');
            successMessage.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4';
            successMessage.innerHTML = '<span class="block sm:inline">' + data.message + '</span>';

            const container = document.querySelector('.max-w-7xl');
            container.insertBefore(successMessage, container.firstChild);

            // Remove success message after 3 seconds
            setTimeout(() => {
                successMessage.remove();
            }, 3000);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while removing the bookmark.');
        });
    }
}
</script>
@endsection
