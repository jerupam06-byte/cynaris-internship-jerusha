@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Browse seeded posts and comments, test Eloquent where(), orderBy(), and with() queries, and compare lazy vs eager loading SQL query counts.')

@section('content')
<section class="page-hero">
    <div class="container page-hero-row">
        <div>
            <span class="eyebrow">Week 3 · Day 4 · Database Integration</span>
            <h1>Posts &amp; Comments Explorer</h1>
            <p class="lead">
                Live demonstration of Laravel migrations, foreign keys with cascade delete,
                <code>Post::hasMany(Comment::class)</code>, <code>Comment::belongsTo(Post::class)</code>,
                and eager loading with <code>with('comments')</code>.
            </p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('posts.schema') }}" class="btn btn-secondary">View DB Schema</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="stats-grid">
            @foreach ($stats as $stat)
                @include('partials.stat-card', ['stat' => $stat])
            @endforeach
        </div>

        <div class="card filter-card">
            <form method="GET" action="{{ route('posts.index') }}" class="filter-form" role="search" aria-label="Filter posts with Eloquent">
                <div class="form-group">
                    <label for="search-posts">Filter by Title / Body (<code>where</code>)</label>
                    <input
                        type="search"
                        id="search-posts"
                        name="q"
                        value="{{ $search }}"
                        placeholder="e.g. Eloquent, Migrations, N+1..."
                    >
                </div>

                <div class="form-group">
                    <label for="min-comments">Min Comments (<code>has</code>)</label>
                    <select id="min-comments" name="min_comments">
                        <option value="0" @selected($minComments === 0)>Any count</option>
                        <option value="2" @selected($minComments === 2)>2+ comments</option>
                        <option value="3" @selected($minComments === 3)>3+ comments</option>
                        <option value="4" @selected($minComments === 4)>4+ comments</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="sort-posts">Order By (<code>orderBy</code>)</label>
                    <select id="sort-posts" name="sort">
                        <option value="latest" @selected($sort === 'latest')>ID Ascending</option>
                        <option value="title_asc" @selected($sort === 'title_asc')>Title (A → Z)</option>
                        <option value="title_desc" @selected($sort === 'title_desc')>Title (Z → A)</option>
                        <option value="most_comments" @selected($sort === 'most_comments')>Most Comments</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Run Query</button>
                    @if ($search !== '' || $minComments > 0 || $sort !== 'latest')
                        <a href="{{ route('posts.index') }}" class="btn btn-ghost">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header-row">
                <div>
                    <h2>Live N+1 Query Comparison</h2>
                    <p class="card-subtitle">
                        Measured directly on the current SQLite database across {{ $benchmark['post_count'] }} posts using <code>DB::enableQueryLog()</code>.
                    </p>
                </div>
                <span class="pill">with('comments') saves {{ max(0, $benchmark['lazy_count'] - $benchmark['eager_count']) }} queries</span>
            </div>

            <div class="nplusone-grid">
                <div class="query-panel query-panel-warn">
                    <div class="query-panel-head">
                        <strong>Lazy Loading (N+1 Problem)</strong>
                        <span class="query-badge query-badge-warn">{{ $benchmark['lazy_count'] }} SQL queries</span>
                    </div>
                    <ol class="sql-log-list">
                        @foreach ($benchmark['lazy_queries'] as $sql)
                            <li><code>{{ $sql }}</code></li>
                        @endforeach
                    </ol>
                </div>

                <div class="query-panel query-panel-ok">
                    <div class="query-panel-head">
                        <strong>Eager Loading (<code>with('comments')</code>)</strong>
                        <span class="query-badge query-badge-ok">{{ $benchmark['eager_count'] }} SQL queries</span>
                    </div>
                    <ol class="sql-log-list">
                        @foreach ($benchmark['eager_queries'] as $sql)
                            <li><code>{{ $sql }}</code></li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header-row">
                <div>
                    <h2>Posts with Eager-Loaded Comments</h2>
                    <p class="card-subtitle">
                        Showing {{ $posts->count() }} {{ Str::plural('post', $posts->count()) }}
                        @if ($search !== '')
                            matching &ldquo;<strong>{{ $search }}</strong>&rdquo;
                        @endif
                        @if ($minComments > 0)
                            with at least <strong>{{ $minComments }}</strong> comments
                        @endif
                    </p>
                </div>
                <span class="pill">Route: posts.index</span>
            </div>

            @if ($posts->isEmpty())
                <div class="empty-state-large">
                    <h3>No matching posts found</h3>
                    <p>Try adjusting the search term or minimum comment filter.</p>
                    <div class="button-row" style="justify-content: center;">
                        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Clear Filters</a>
                    </div>
                </div>
            @else
                <div class="post-list">
                    @foreach ($posts as $post)
                        <article class="post-card">
                            <div class="post-card-head">
                                <div>
                                    <span class="mono-cell">Post #{{ $post->id }}</span>
                                    <h3 class="post-card-title">
                                        <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                    </h3>
                                </div>
                                <div class="post-card-meta">
                                    <span class="pill">{{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}</span>
                                    <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary btn-sm">View Post</a>
                                </div>
                            </div>

                            <p class="post-card-body">{{ Str::limit($post->body, 220) }}</p>

                            <div class="comment-preview-list">
                                @foreach ($post->comments as $comment)
                                    <div class="comment-preview-item">
                                        <div class="comment-meta">
                                            <strong>{{ $comment->author_name }}</strong>
                                            <span class="mono-cell">comment #{{ $comment->id }} → post_id={{ $comment->post_id }}</span>
                                        </div>
                                        <p>{{ Str::limit($comment->body, 140) }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
