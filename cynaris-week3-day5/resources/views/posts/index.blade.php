@extends('layouts.app')

@section('title', 'Blog Posts — Cynaris Journal')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <span class="eyebrow">Laravel 13 &middot; Eloquent ORM &middot; Full CRUD</span>
            <h1>Engineering notes, tutorials, and practical web development guides.</h1>
            <p>
                Create, browse, read, edit, and delete blog posts backed by database migrations,
                Form Request validation, Eloquent pagination, and CSRF-protected forms.
            </p>
            <div class="hero-actions">
                <a href="{{ route('posts.create') }}" class="btn btn-primary">+ Create New Post</a>
                @if ($filters['q'] || $filters['category'] || $filters['status'])
                    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Clear Active Filters</a>
                @endif
            </div>
        </div>

        <div class="stats-grid" aria-label="Blog statistics">
            <div class="stat-card">
                <span class="stat-value">{{ $stats['total'] }}</span>
                <span class="stat-label">Total Posts</span>
            </div>
            <div class="stat-card">
                <span class="stat-value">{{ $stats['published'] }}</span>
                <span class="stat-label">Published</span>
            </div>
            <div class="stat-card">
                <span class="stat-value">{{ $stats['drafts'] }}</span>
                <span class="stat-label">Drafts</span>
            </div>
            <div class="stat-card">
                <span class="stat-value">{{ $stats['categories'] }}</span>
                <span class="stat-label">Categories</span>
            </div>
        </div>
    </section>

    <section class="filter-bar" aria-label="Search and filter posts">
        <form action="{{ route('posts.index') }}" method="GET" class="filter-form">
            <div class="filter-field filter-search">
                <label for="search-input" class="sr-only">Search posts</label>
                <input
                    id="search-input"
                    type="search"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="Search by title, author, category, or keyword..."
                    class="form-control"
                >
            </div>

            <div class="filter-field">
                <label for="category-filter" class="sr-only">Filter by category</label>
                <select id="category-filter" name="category" class="form-control">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected($filters['category'] === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-field">
                <label for="status-filter" class="sr-only">Filter by status</label>
                <select id="status-filter" name="status" class="form-control">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($filters['status'] === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Filter</button>
                @if ($filters['q'] || $filters['category'] || $filters['status'])
                    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </section>

    @if ($posts->isEmpty())
        <section class="empty-state">
            <div class="empty-icon" aria-hidden="true">&#128221;</div>
            <h2>No blog posts found</h2>
            @if ($filters['q'] || $filters['category'] || $filters['status'])
                <p>No posts matched your current search or filter settings. Try broadening your query or resetting filters.</p>
                <a href="{{ route('posts.index') }}" class="btn btn-secondary">Show All Posts</a>
            @else
                <p>Your blog is ready for its first article. Publish a post using the create form.</p>
                <a href="{{ route('posts.create') }}" class="btn btn-primary">Write Your First Post</a>
            @endif
        </section>
    @else
        <section class="posts-section" aria-label="Blog posts list">
            <div class="section-heading">
                <h2>
                    @if ($filters['status'] === 'published')
                        Published Posts
                    @elseif ($filters['status'] === 'draft')
                        Draft Posts
                    @elseif ($filters['category'])
                        {{ $filters['category'] }} Articles
                    @else
                        Latest Posts
                    @endif
                </h2>
                <span class="result-count">
                    Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }} &middot; {{ $posts->total() }} {{ Str::plural('result', $posts->total()) }}
                </span>
            </div>

            <div class="posts-grid">
                @foreach ($posts as $post)
                    <article class="post-card">
                        <div class="post-card-top">
                            <span class="badge badge-category">{{ $post->category }}</span>
                            <span class="badge {{ $post->status === 'published' ? 'badge-published' : 'badge-draft' }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </div>

                        <h3 class="post-card-title">
                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                        </h3>

                        <p class="post-card-excerpt">{{ $post->display_excerpt }}</p>

                        <div class="post-card-meta">
                            <span>By <strong>{{ $post->author }}</strong></span>
                            <span>{{ $post->display_date }} &middot; {{ $post->reading_time }} min read</span>
                        </div>

                        <div class="post-card-actions">
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-ghost btn-sm">Read More</a>
                            <div class="card-action-group">
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form
                                    action="{{ route('posts.destroy', $post) }}"
                                    method="POST"
                                    class="inline-form"
                                    data-delete-form
                                    data-post-title="{{ $post->title }}"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-outline btn-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{ $posts->links('partials.pagination') }}
        </section>
    @endif
@endsection
