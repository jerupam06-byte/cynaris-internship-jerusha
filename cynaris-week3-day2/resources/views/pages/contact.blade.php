@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Submit a validated, CSRF-protected inquiry through the Laravel ContactController demonstration form.')

@section('content')
    <section class="page-header">
        <div class="container">
            <span class="section-kicker">Contact Form</span>
            <h1>Get in touch</h1>
            <p>
                Submit the form below to test Laravel <code>POST</code> routing, server-side validation,
                <code>@csrf</code> protection, sticky <code>old()</code> values, and flash confirmation messages.
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container contact-grid">
            <aside class="stack-gap" aria-label="Contact details">
                <article class="card">
                    <h2>Project Information</h2>
                    <dl class="detail-list">
                        @foreach ($contactDetails as $detail)
                            <div class="detail-item">
                                <dt>{{ $detail['label'] }}</dt>
                                <dd>
                                    <strong>{{ $detail['value'] }}</strong>
                                    <span>{{ $detail['hint'] }}</span>
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </article>

                <article class="card info-card">
                    <h3>Session Submissions</h3>
                    <p>
                        You currently have <strong>{{ $submissionCount }}</strong>
                        {{ $submissionCount === 1 ? 'recorded inquiry' : 'recorded inquiries' }} in this browser session.
                    </p>
                    <a href="{{ route('contact.submissions') }}" class="text-link">
                        Open submissions log <span aria-hidden="true">&rarr;</span>
                    </a>
                </article>
            </aside>

            <article class="card form-card">
                <h2>Send a Message</h2>
                <p class="card-subtitle">All fields are required and validated server-side in <code>ContactController@submit</code>.</p>

                <form action="{{ route('contact.submit') }}" method="POST" class="contact-form" novalidate>
                    @csrf

                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="name">Full Name <span class="required-mark" aria-hidden="true">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="e.g., Aarav Nair"
                                autocomplete="name"
                                required
                                minlength="2"
                                maxlength="100"
                                @error('name') aria-invalid="true" aria-describedby="name-error" class="is-invalid" @enderror
                            >
                            @error('name')
                                <p id="name-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="required-mark" aria-hidden="true">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                                autocomplete="email"
                                required
                                maxlength="150"
                                @error('email') aria-invalid="true" aria-describedby="email-error" class="is-invalid" @enderror
                            >
                            @error('email')
                                <p id="email-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="topic">Inquiry Topic <span class="required-mark" aria-hidden="true">*</span></label>
                            <select
                                id="topic"
                                name="topic"
                                required
                                @error('topic') aria-invalid="true" aria-describedby="topic-error" class="is-invalid" @enderror
                            >
                                <option value="">Select a topic...</option>
                                @foreach ($topics as $key => $label)
                                    <option value="{{ $key }}" @selected(old('topic') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('topic')
                                <p id="topic-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject <span class="required-mark" aria-hidden="true">*</span></label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                placeholder="Brief summary of your message"
                                required
                                minlength="3"
                                maxlength="120"
                                @error('subject') aria-invalid="true" aria-describedby="subject-error" class="is-invalid" @enderror
                            >
                            @error('subject')
                                <p id="subject-error" class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="label-row">
                            <label for="message">Message <span class="required-mark" aria-hidden="true">*</span></label>
                            <span id="message-counter" class="char-counter" aria-live="polite">0 / 1000</span>
                        </div>
                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            placeholder="Write your message here (minimum 10 characters)..."
                            required
                            minlength="10"
                            maxlength="1000"
                            @error('message') aria-invalid="true" aria-describedby="message-error" class="is-invalid" @enderror
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p id="message-error" class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Send Message</button>
                        <button type="reset" class="btn btn-ghost">Reset Form</button>
                    </div>
                </form>
            </article>
        </div>
    </section>
@endsection
