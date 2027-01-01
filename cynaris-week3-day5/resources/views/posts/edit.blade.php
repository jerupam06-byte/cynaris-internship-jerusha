@extends('layouts.app')

@section('title', 'Edit: ' . $post->title . ' — Cynaris Journal')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('posts.index') }}">All Posts</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('posts.show', $post) }}">{{ Str::limit($post->title, 40) }}</a>
        <span aria-hidden="true">/</span>
        <span>Edit</span>
    </nav>

    <section class="form-card">
        <header class="form-card-header">
            <span class="eyebrow">Update Operation &middot; PUT /posts/{{ $post->id }}</span>
            <h1>Edit Blog Post</h1>
            <p>Update the post content below. Unique title validation uses <code>Rule::unique()-&gt;ignore({{ $post->id }})</code> so keeping this title is allowed.</p>
        </header>

        <form action="{{ route('posts.update', $post) }}" method="POST" novalidate class="post-form">
            @csrf
            @method('PUT')

            @include('posts._form')

            <div class="form-actions">
                <div class="form-actions-left">
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary">Cancel</a>
                </div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </section>
@endsection
