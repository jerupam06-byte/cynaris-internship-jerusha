@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Browse, search, filter, create, edit, and delete products using Laravel MVC architecture and resource routing.')

@section('content')
<section class="page-hero">
    <div class="container page-hero-row">
        <div>
            <span class="eyebrow">Week 3 · Day 3 · MVC Architecture</span>
            <h1>Product Management Catalog</h1>
            <p class="lead">
                A complete Laravel CRUD application demonstrating separation of concerns across
                <code>Product</code> &amp; <code>Category</code> models, <code>ProductController</code>,
                resource routes with route model binding, and Blade templates.
            </p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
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
            <form method="GET" action="{{ route('products.index') }}" class="filter-form" role="search" aria-label="Filter products">
                <div class="form-group">
                    <label for="search-input">Search Products</label>
                    <input
                        type="search"
                        id="search-input"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search by name, description, or category..."
                    >
                </div>

                <div class="form-group">
                    <label for="category-filter">Category</label>
                    <select id="category-filter" name="category">
                        <option value="">All Categories</option>
                        @foreach ($categories as $categoryName)
                            <option value="{{ $categoryName }}" @selected($selectedCategory === $categoryName)>
                                {{ $categoryName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Apply Filter</button>
                    @if ($search !== '' || $selectedCategory !== '')
                        <a href="{{ route('products.index') }}" class="btn btn-ghost">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-header-row">
                <div>
                    <h2>Catalog Inventory</h2>
                    <p class="card-subtitle">
                        Showing {{ $products->count() }} of {{ $products->total() }}
                        {{ Str::plural('product', $products->total()) }}
                        @if ($selectedCategory !== '')
                            in <strong>{{ $selectedCategory }}</strong>
                        @endif
                        @if ($search !== '')
                            matching &ldquo;<strong>{{ $search }}</strong>&rdquo;
                        @endif
                    </p>
                </div>
                <span class="pill">Resource Route: products.index</span>
            </div>

            @if ($products->isEmpty())
                <div class="empty-state-large">
                    <h3>No products found</h3>
                    <p>
                        @if ($search !== '' || $selectedCategory !== '')
                            No products match your current filter. Try clearing your filters or adding a new item.
                        @else
                            Your catalog is currently empty. Create your first product to test the full MVC flow.
                        @endif
                    </p>
                    <div class="button-row" style="justify-content: center;">
                        @if ($search !== '' || $selectedCategory !== '')
                            <a href="{{ route('products.index') }}" class="btn btn-secondary">Clear Filters</a>
                        @endif
                        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Create First Product</a>
                    </div>
                </div>
            @else
                <div class="table-wrap">
                    <table class="data-table products-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th class="text-right">Price</th>
                                <th>Updated</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td class="mono-cell">#{{ $product->id }}</td>
                                    <td>
                                        <a href="{{ route('products.show', $product) }}" class="product-title-link">
                                            {{ $product->name }}
                                        </a>
                                        @if ($product->description)
                                            <p class="product-desc-preview">{{ Str::limit($product->description, 88) }}</p>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="pill">{{ $product->category }}</span>
                                    </td>
                                    <td class="text-right price-cell">{{ $product->formatted_price }}</td>
                                    <td class="date-cell">{{ $product->updated_at?->format('d M Y') }}</td>
                                    <td class="text-right">
                                        <div class="table-actions">
                                            <a href="{{ route('products.show', $product) }}" class="btn btn-ghost btn-sm">View</a>
                                            <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary btn-sm">Edit</a>
                                            <form
                                                method="POST"
                                                action="{{ route('products.destroy', $product) }}"
                                                class="inline-form"
                                                onsubmit="return confirm('Are you sure you want to delete {{ addslashes($product->name) }}?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($products->hasPages())
                    <nav class="pagination-wrap" aria-label="Product pagination">
                        <span class="pagination-summary">
                            Page {{ $products->currentPage() }} of {{ $products->lastPage() }}
                        </span>
                        <div class="pagination-links">
                            @if ($products->onFirstPage())
                                <span class="btn btn-ghost btn-sm is-disabled" aria-disabled="true">Previous</span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="btn btn-secondary btn-sm" rel="prev">Previous</a>
                            @endif

                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="btn btn-secondary btn-sm" rel="next">Next</a>
                            @else
                                <span class="btn btn-ghost btn-sm is-disabled" aria-disabled="true">Next</span>
                            @endif
                        </div>
                    </nav>
                @endif
            @endif
        </div>
    </div>
</section>
@endsection
