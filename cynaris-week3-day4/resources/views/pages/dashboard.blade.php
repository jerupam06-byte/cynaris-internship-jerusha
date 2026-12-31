@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Dashboard summarizing Laravel routes, controllers, Blade directives, safe environment metadata, and recent contact submissions.')

@section('content')
    <section class="page-header">
        <div class="container header-split">
            <div>
                <span class="section-kicker">Overview Dashboard</span>
                <h1>Application Health &amp; MVC Inventory</h1>
                <p>Live summary of registered routes, Blade template directives, safe runtime config, and session inquiries.</p>
            </div>
            <div class="button-row">
                <a href="{{ route('contact') }}" class="btn btn-primary">New Inquiry</a>
                <a href="{{ route('contact.submissions') }}" class="btn btn-secondary">All Submissions ({{ $totalSubmissions }})</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container stack-gap">
            <div class="stats-grid" aria-label="Dashboard statistics">
                @foreach ($stats as $stat)
                    @include('partials.stat-card', ['stat' => $stat])
                @endforeach
            </div>

            <article class="card">
                <div class="card-header-row">
                    <div>
                        <h2>Registered Web Routes</h2>
                        <p class="card-subtitle">Defined in <code>routes/web.php</code> across HomeController and ContactController.</p>
                    </div>
                    <span class="pill">{{ count($routeInventory) }} routes</span>
                </div>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Method</th>
                                <th>URI</th>
                                <th>Route Name</th>
                                <th>Controller Action</th>
                                <th>Purpose</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($routeInventory as $route)
                                <tr>
                                    <td>
                                        <span class="method-badge method-{{ strtolower($route['method']) }}">{{ $route['method'] }}</span>
                                    </td>
                                    <td><code>{{ $route['uri'] }}</code></td>
                                    <td><code>{{ $route['name'] }}</code></td>
                                    <td>{{ $route['action'] }}</td>
                                    <td>{{ $route['purpose'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </article>

            <div class="dashboard-grid">
                <article class="card">
                    <div class="card-header-row">
                        <div>
                            <h2>Blade &amp; Data Binding Checklist</h2>
                            <p class="card-subtitle">Required Week 3 Day 2 templating directives.</p>
                        </div>
                    </div>

                    <ul class="directive-list">
                        @foreach ($bladeChecklist as $item)
                            <li>
                                <div>
                                    <code>{{ $item['directive'] }}</code>
                                    <p>{{ $item['usage'] }}</p>
                                </div>
                                <span class="status-tag is-complete">{{ $item['status'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>

                <article class="card">
                    <div class="card-header-row">
                        <div>
                            <h2>Environment Summary</h2>
                            <p class="card-subtitle">Non-sensitive configuration only; keys and secrets remain hidden.</p>
                        </div>
                    </div>

                    <dl class="env-list">
                        @foreach ($environmentSummary as $key => $value)
                            <div class="env-row">
                                <dt>{{ $key }}</dt>
                                <dd><code>{{ $value }}</code></dd>
                            </div>
                        @endforeach
                    </dl>
                </article>
            </div>

            <article class="card">
                <div class="card-header-row">
                    <div>
                        <h2>Recent Contact Submissions</h2>
                        <p class="card-subtitle">Stored in your local session for demo verification.</p>
                    </div>
                    <a href="{{ route('contact.submissions') }}" class="text-link">View all <span aria-hidden="true">&rarr;</span></a>
                </div>

                @forelse ($recentSubmissions as $entry)
                    <div class="submission-row">
                        <div>
                            <strong>{{ $entry['subject'] }}</strong>
                            <p class="submission-meta">
                                {{ $entry['name'] }} ({{ $entry['email'] }}) · {{ $entry['topic_label'] }} · {{ $entry['submitted_at'] }}
                            </p>
                        </div>
                        <code class="ref-code">{{ $entry['reference'] }}</code>
                    </div>
                @empty
                    <div class="empty-state">
                        <p>No contact inquiries have been submitted in this session yet.</p>
                        <a href="{{ route('contact') }}" class="btn btn-secondary">Test the contact form</a>
                    </div>
                @endforelse
            </article>
        </div>
    </section>
@endsection
