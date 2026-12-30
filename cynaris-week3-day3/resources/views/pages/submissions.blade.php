@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Review contact inquiries validated and stored in the current Laravel session.')

@section('content')
    <section class="page-header">
        <div class="container header-split">
            <div>
                <span class="section-kicker">Session Storage Log</span>
                <h1>Submitted Contact Inquiries</h1>
                <p>Showing {{ $totalSubmissions }} {{ $totalSubmissions === 1 ? 'entry' : 'entries' }} recorded safely in your current session.</p>
            </div>
            <div class="button-row">
                <a href="{{ route('contact') }}" class="btn btn-primary">New Inquiry</a>
                @if ($totalSubmissions > 0)
                    <form action="{{ route('contact.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Clear All</button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @forelse ($submissions as $entry)
                <article class="card submission-card">
                    <div class="card-header-row">
                        <div>
                            <div class="submission-badges">
                                <code class="ref-code">{{ $entry['reference'] }}</code>
                                <span class="pill pill-subtle">{{ $entry['topic_label'] }}</span>
                            </div>
                            <h2>{{ $entry['subject'] }}</h2>
                        </div>
                        <span class="submission-time">{{ $entry['submitted_at'] }}</span>
                    </div>
                    <p class="submission-message">{{ $entry['message'] }}</p>
                    <p class="submission-meta">
                        From <strong>{{ $entry['name'] }}</strong> &lt;{{ $entry['email'] }}&gt;
                    </p>
                </article>
            @empty
                <article class="card empty-state-large">
                    <h2>No submissions yet</h2>
                    <p>Send a test message from the Contact page to see validated session persistence in action.</p>
                    <a href="{{ route('contact') }}" class="btn btn-primary">Go to Contact Form</a>
                </article>
            @endforelse
        </div>
    </section>
@endsection
