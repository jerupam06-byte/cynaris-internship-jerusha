@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Welcome to the Cynaris Laravel Portal demonstrating Laravel routing, MVC controllers, Blade layouts, and validated contact forms.')

@section('content')
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">{{ $assignmentLabel }}</span>
                <h1>Modern Laravel Basics, built with clean MVC structure.</h1>
                <p class="hero-lead">
                    Welcome to <strong>{{ $appName }}</strong> — a responsive demonstration application by
                    <strong>{{ $internName }}</strong> ({{ $role }}) showcasing named routing, controllers,
                    <code>compact()</code> view binding, reusable Blade layouts, and validated form workflows.
                </p>
                <div class="button-row">
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Open Dashboard</a>
                    <a href="{{ route('contact') }}" class="btn btn-secondary">Submit Contact Form</a>
                </div>
            </div>

            <aside class="hero-panel" aria-label="Assignment snapshot">
                <div class="hero-panel-header">
                    <span class="status-dot" aria-hidden="true"></span>
                    <span>Application Architecture</span>
                </div>
                <pre class="code-preview"><code>Route::get('/', [HomeController::class, 'index'])
    -&gt;name('home');

Route::get('/about', [HomeController::class, 'about'])
    -&gt;name('about');

Route::get('/dashboard', [HomeController::class, 'dashboard'])
    -&gt;name('dashboard');

Route::get('/contact', [ContactController::class, 'show'])
    -&gt;name('contact');

Route::post('/contact', [ContactController::class, 'submit'])
    -&gt;name('contact.submit');</code></pre>
            </aside>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="stats-grid" aria-label="Key project metrics">
                @foreach ($stats as $stat)
                    @include('partials.stat-card', ['stat' => $stat])
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-heading">
                <span class="section-kicker">Core Concepts</span>
                <h2>What this Laravel app demonstrates</h2>
                <p>Each requirement from Week 3 Day 2 is organized cleanly across routes, controllers, views, and partials.</p>
            </div>

            <div class="card-grid card-grid-2">
                @foreach ($features as $feature)
                    <article class="card feature-card">
                        <span class="pill">{{ $feature['tag'] }}</span>
                        <h3>{{ $feature['title'] }}</h3>
                        <p>{{ $feature['description'] }}</p>
                        <a href="{{ route($feature['route']) }}" class="text-link">
                            {{ $feature['linkText'] }} <span aria-hidden="true">&rarr;</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading">
                <span class="section-kicker">Request Flow</span>
                <h2>How every page is rendered</h2>
            </div>

            <ol class="lifecycle-grid">
                @foreach ($lifecycle as $item)
                    <li class="lifecycle-step">
                        <span class="step-number">{{ $item['step'] }}</span>
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['detail'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endsection
