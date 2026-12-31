@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Edit an existing product record using Laravel route model binding and PUT method spoofing.')

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('products.index') }}">Products</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Edit</span>
        </nav>
        <h1>Edit Product</h1>
        <p class="lead">
            Updating <strong>{{ $product->name }}</strong> (#{{ $product->id }}) via
            <code>ProductController@update(Request $request, Product $product)</code>.
        </p>
    </div>
</section>

<section class="section">
    <div class="container form-layout">
        <div class="card form-card">
            <div class="card-header-row">
                <div>
                    <h2>Update Product Details</h2>
                    <p class="card-subtitle">HTML forms use <code>@method('PUT')</code> spoofing to match the RESTful route.</p>
                </div>
                <span class="pill">PUT · products.update</span>
            </div>

            <form method="POST" action="{{ route('products.update', $product) }}" class="contact-form" novalidate>
                @csrf
                @method('PUT')

                @include('products._form', ['product' => $product, 'categories' => $categories])

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Product</button>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary">View Product</a>
                    <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>

        <aside class="card info-card">
            <span class="pill">Danger Zone</span>
            <h2 style="margin-top: 0.75rem;">Remove This Product</h2>
            <p>
                Deleting this record sends a <code>DELETE</code> request via <code>@method('DELETE')</code> to
                <code>products.destroy</code> and permanently removes it from the database.
            </p>
            <form
                method="POST"
                action="{{ route('products.destroy', $product) }}"
                onsubmit="return confirm('Permanently delete {{ addslashes($product->name) }}?');"
                style="margin-top: 1rem;"
            >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Product</button>
            </form>
        </aside>
    </div>
</section>
@endsection
