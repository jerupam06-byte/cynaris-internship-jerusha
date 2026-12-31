@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'View a single post and all related comments retrieved through Eloquent hasMany and belongsTo relationships.')

@section('content')
<section class="page-hero">
    <div class="container page-hero-row">
        <div>
            <span class="eyebrow">Week 3 · Day 4 · Post #{{ $post->id }}</span>
            <h1>{{ $post->title }}</h1>
            <p class="lead">
                Retrieved via route model binding and eager-loaded with <code>$post-&gt;load('comments')</code>.
            </p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">← Back to Posts</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card" style="margin-bottom: 1.5rem;">
            <div class="card-header-row">
                <div>
                    <h2>Post Content</h2>
                    <p class="card-subtitle">
                        Created {{ $post->created_at?->format('d M Y, H:i') }} · {{ $post->comments->count() }} {{ Str::plural('comment', $post->comments->count()) }}
                    </p>
                </div>
                <span class="pill">posts.id = {{ $post->id }}</span>
            </div>

            <div class="post-full-body">
                @foreach (explode("\n\n", $post->body) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>

        <div class="card">
            <div class="card-header-row">
                <div>
                    <h2>Comments ({{ $post->comments->count() }})</h2>
                    <p class="card-subtitle">
                        Child records matching <code>comments.post_id = {{ $post->id }}</code> via <code>$post-&gt;comments</code>.
                    </p>
                </div>
                <span class="pill">ON DELETE CASCADE</span>
            </div>

            @if ($post->comments->isEmpty())
                <div class="empty-state-large">
                    <h3>No comments yet</h3>
                    <p>This post has no associated comment records.</p>
                </div>
            @else
                <div class="comment-preview-list">
                    @foreach ($post->comments as $comment)
                        <article class="comment-preview-item">
                            <div class="comment-meta">
                                <strong>{{ $comment->author_name }}</strong>
                                <span class="mono-cell">id={{ $comment->id }} · post_id={{ $comment->post_id }} · {{ $comment->created_at?->format('d M Y') }}</span>
                            </div>
                            <p>{{ $comment->body }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
