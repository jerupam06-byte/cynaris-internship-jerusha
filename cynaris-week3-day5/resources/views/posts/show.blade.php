@extends('layouts.app')

@section('title', $post->title . ' — Cynaris Journal')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('posts.index') }}">All Posts</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('posts.index', ['category' => $post->category]) }}">{{ $post->category }}</a>
        <span aria-hidden="true">/</span>
        <span>{{ Str::limit($post->title, 45) }}</span>
    </nav>

    <article class="article-card">
        <header class="article-header">
            <div class="article-badges">
                <span class="badge badge-category">{{ $post->category }}</span>
                <span class="badge {{ $post->status === 'published' ? 'badge-published' : 'badge-draft' }}">
                    {{ ucfirst($post->status) }}
                </span>
            </div>

            <h1 class="article-title">{{ $post->title }}</h1>

            @if ($post->excerpt)
                <p class="article-lead">{{ $post->excerpt }}</p>
            @endif

            <div class="article-meta-bar">
                <div class="author-meta">
                    <span class="author-avatar" aria-hidden="true">{{ strtoupper(substr($post->author, 0, 1)) }}</span>
                    <div>
                        <strong class="author-name">{{ $post->author }}</strong>
                        <span class="article-date">
                            {{ $post->status === 'published' ? 'Published' : 'Saved' }} {{ $post->display_date }}
                            &middot; {{ $post->reading_time }} min read
                            @if ($post->updated_at && $post->created_at && $post->updated_at->gt($post->created_at))
                                &middot; Updated {{ $post->updated_at->diffForHumans() }}
                            @endif
                        </span>
                    </div>
                </div>

                <div class="article-actions">
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary btn-sm">Edit Post</a>
                    <form
                        action="{{ route('posts.destroy', $post) }}"
                        method="POST"
                        class="inline-form"
                        data-delete-form
                        data-post-title="{{ $post->title }}"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete Post</button>
                    </form>
                </div>
            </div>
        </header>

        <div class="article-content">
            @foreach (preg_split('/\r?\n\s*\r?\n/', trim($post->body)) as $paragraph)
                <p>{!! nl2br(e(trim($paragraph))) !!}</p>
            @endforeach
        </div>

        <footer class="article-footer">
            <div class="article-meta-details">
                <span><strong>Post ID:</strong> #{{ $post->id }}</span>
                <span><strong>Slug:</strong> <code>{{ $post->slug }}</code></span>
                <span><strong>Created:</strong> {{ $post->created_at?->format('M j, Y g:i A') }}</span>
            </div>

            <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-sm">&larr; Back to All Posts</a>
        </footer>
    </article>

    @if ($previousPost || $nextPost)
        <nav class="adjacent-nav" aria-label="Adjacent posts">
            @if ($previousPost)
                <a href="{{ route('posts.show', $previousPost) }}" class="adjacent-card">
                    <span class="adjacent-label">&larr; Older Post</span>
                    <strong>{{ $previousPost->title }}</strong>
                </a>
            @else
                <div class="adjacent-placeholder"></div>
            @endif

            @if ($nextPost)
                <a href="{{ route('posts.show', $nextPost) }}" class="adjacent-card adjacent-next">
                    <span class="adjacent-label">Newer Post &rarr;</span>
                    <strong>{{ $nextPost->title }}</strong>
                </a>
            @endif
        </nav>
    @endif

    @if ($relatedPosts->isNotEmpty())
        <section class="related-section" aria-label="Related posts">
            <h2>More in {{ $post->category }}</h2>
            <div class="related-grid">
                @foreach ($relatedPosts as $related)
                    <a href="{{ route('posts.show', $related) }}" class="related-card">
                        <span class="badge {{ $related->status === 'published' ? 'badge-published' : 'badge-draft' }}">
                            {{ ucfirst($related->status) }}
                        </span>
                        <h3>{{ $related->title }}</h3>
                        <p>{{ $related->author }} &middot; {{ $related->display_date }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
