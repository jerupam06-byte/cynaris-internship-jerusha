@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Learn about the Cynaris Week 3 Day 2 Laravel Basics project, MVC architecture, and security best practices.')

@section('content')
    <section class="page-header">
        <div class="container">
            <span class="section-kicker">About the Project</span>
            <h1>Built to practice clean Laravel fundamentals</h1>
            <p>
                A structured continuation from raw PHP fundamentals into Laravel's MVC architecture,
                reusable Blade templating, and secure server-side request handling.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container about-grid">
            <article class="card profile-card">
                <div class="avatar-circle" aria-hidden="true">JF</div>
                <h2>{{ $internProfile['name'] }}</h2>
                <p class="profile-role">{{ $internProfile['role'] }}</p>
                <p class="profile-meta">{{ $internProfile['program'] }}<br>{{ $internProfile['module'] }}</p>
                <div class="tag-list" aria-label="Technology stack">
                    @foreach ($internProfile['stack'] as $tech)
                        <span class="pill pill-subtle">{{ $tech }}</span>
                    @endforeach
                </div>
            </article>

            <div class="stack-gap">
                <article class="card">
                    <h2>MVC Layer Responsibilities</h2>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Layer</th>
                                    <th>Location</th>
                                    <th>Responsibility</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mvcLayers as $item)
                                    <tr>
                                        <td><strong>{{ $item['layer'] }}</strong></td>
                                        <td><code>{{ $item['file'] }}</code></td>
                                        <td>{{ $item['responsibility'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="card">
                    <h2>Security &amp; Environment Practices</h2>
                    <ul class="check-list">
                        @foreach ($securityPractices as $practice)
                            <li>{{ $practice }}</li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <section class="section section-muted">
        <div class="container">
            <div class="section-heading">
                <span class="section-kicker">Internship Progression</span>
                <h2>From Git basics to Laravel MVC</h2>
            </div>

            <div class="timeline">
                @foreach ($milestones as $milestone)
                    <article class="card timeline-item">
                        <div class="timeline-head">
                            <span class="pill">{{ $milestone['period'] }}</span>
                            <span class="status-tag{{ $milestone['status'] === 'Current Module' ? ' is-current' : '' }}">
                                {{ $milestone['status'] }}
                            </span>
                        </div>
                        <h3>{{ $milestone['title'] }}</h3>
                        <p>{{ $milestone['summary'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
