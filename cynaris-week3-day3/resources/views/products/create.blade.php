@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Add a new product to the Laravel MVC catalog with server-side validation and CSRF protection.')

@section('content')
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('products.index') }}">Products</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Create Product</span>
        </nav>
        <h1>Add a New Product</h1>
        <p class="lead">
            Submit this CSRF-protected form to trigger <code>ProductController@store</code>, validate input,
            link a <code>Category</code> model, and persist the record with Eloquent.
        </p>
    </div>
</section>

<section class="section">
    <div class="container form-layout">
        <div class="card form-card">
            <div class="card-header-row">
                <div>
                    <h2>Product Details</h2>
                    <p class="card-subtitle">Fields marked with <span class="required-mark">*</span> are required.</p>
                </div>
                <span class="pill">POST · products.store</span>
            </div>

            <form method="POST" action="{{ route('products.store') }}" class="contact-form" novalidate>
                @csrf

                @include('products._form', ['categories' => $categories])

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Product</button>
                    <a href="{{ route('products.index') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>

        <aside class="card info-card">
            <span class="pill">Validation Rules</span>
            <h2 style="margin-top: 0.75rem;">What happens on submit?</h2>
            <ul class="check-list">
                <li><code>@csrf</code> token protects against cross-site request forgery.</li>
                <li><code>name</code> is required (2–150 characters).</li>
                <li><code>category</code> is required and linked to a <code>Category</code> record.</li>
                <li><code>price</code> must be a number greater than <code>0</code>.</li>
                <li><code>description</code> is optional (up to 2,000 characters).</li>
                <li>Invalid input redirects back with <code>old()</code> values and error messages.</li>
            </ul>
        </aside>
    </div>
</section>
@endsection
