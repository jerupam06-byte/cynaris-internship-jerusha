@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'View full product details loaded via Laravel route model binding.')

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('products.index') }}">Products</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $product->name }}</span>
        </nav>

        <div class="page-hero-row">
            <div>
                <span class="pill">{{ $product->category }}</span>
                <h1 class="detail-title">{{ $product->name }}</h1>
                <p class="lead price-hero">{{ $product->formatted_price }}</p>
            </div>
            <div class="button-row">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary">Edit Product</a>
                <form
                    method="POST"
                    action="{{ route('products.destroy', $product) }}"
                    class="inline-form"
                    onsubmit="return confirm('Delete {{ addslashes($product->name) }} permanently?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Product</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container detail-grid">
        <div class="card">
            <div class="card-header-row">
                <h2>Product Overview</h2>
                <span class="pill pill-subtle">ID #{{ $product->id }}</span>
            </div>

            <p class="product-full-description">
                {{ $product->description ?: 'No description has been provided for this product yet.' }}
            </p>

            <div class="divider"></div>

            <h3>Record Metadata</h3>
            <dl class="env-list">
                <div class="env-row">
                    <dt>Product ID</dt>
                    <dd><code>#{{ $product->id }}</code></dd>
                </div>
                <div class="env-row">
                    <dt>Category</dt>
                    <dd><span class="pill">{{ $product->category }}</span></dd>
                </div>
                <div class="env-row">
                    <dt>Category Relation (FK)</dt>
                    <dd>
                        @if ($product->categoryRecord)
                            <span>{{ $product->categoryRecord->name }} (<code>category_id: {{ $product->categoryRecord->id }}</code>)</span>
                        @else
                            <span>Not linked</span>
                        @endif
                    </dd>
                </div>
                <div class="env-row">
                    <dt>Price</dt>
                    <dd><strong>{{ $product->formatted_price }}</strong></dd>
                </div>
                <div class="env-row">
                    <dt>Created At</dt>
                    <dd>{{ $product->created_at?->format('d M Y, h:i A') }}</dd>
                </div>
                <div class="env-row">
                    <dt>Last Updated</dt>
                    <dd>{{ $product->updated_at?->format('d M Y, h:i A') }}</dd>
                </div>
            </dl>

            <div class="form-actions" style="margin-top: 1.5rem;">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">&larr; Back to Products</a>
                <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">Edit Details</a>
            </div>
        </div>

        <aside class="card info-card">
            <span class="pill">MVC Lifecycle Note</span>
            <h2 style="margin-top: 0.75rem;">Route Model Binding</h2>
            <p>
                This page is served by <code>ProductController@show(Product $product)</code> via the named
                resource route <code>products.show</code>.
            </p>
            <p>
                Laravel automatically queries the <code>products</code> table using the URL ID
                (<code>/products/{{ $product->id }}</code>) and injects the matching <code>Product</code> instance,
                returning a <strong>404 Not Found</strong> response automatically if the record does not exist.
            </p>
            @if ($product->categoryRecord && $product->categoryRecord->description)
                <div class="divider"></div>
                <h3>About Category: {{ $product->categoryRecord->name }}</h3>
                <p>{{ $product->categoryRecord->description }}</p>
            @endif
        </aside>
    </div>
</section>
@endsection
