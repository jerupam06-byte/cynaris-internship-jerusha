@extends('layouts.app')

@section('title', 'Create New Post — Cynaris Journal')

@section('content')
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('posts.index') }}">All Posts</a>
        <span aria-hidden="true">/</span>
        <span>Create Post</span>
    </nav>

    <section class="form-card">
        <header class="form-card-header">
            <span class="eyebrow">Create Operation &middot; POST /posts</span>
            <h1>Create New Blog Post</h1>
            <p>Fill out the article details below. Server-side validation is handled by <code>StorePostRequest</code> with CSRF protection enabled.</p>
        </header>

        <form action="{{ route('posts.store') }}" method="POST" novalidate class="post-form">
            @csrf

            @include('posts._form')

            <div class="form-actions">
                <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Publish Blog Post</button>
            </div>
        </form>
    </section>
@endsection
