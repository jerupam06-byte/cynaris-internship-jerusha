@if (session('success'))
    <div class="alert alert-success" role="status" data-dismissible>
        <div class="alert-body">
            <strong>Success</strong>
            <p>{{ session('success') }}</p>
            @if (session('submitted_inquiry'))
                @php $inquiry = session('submitted_inquiry'); @endphp
                <p class="alert-meta">
                    Reference: <code>{{ $inquiry['reference'] }}</code> · Topic: {{ $inquiry['topic_label'] }} ·
                    <a href="{{ route('contact.submissions') }}">View submissions</a>
                </p>
            @endif
        </div>
        <button type="button" class="alert-close" aria-label="Dismiss notification">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert" data-dismissible>
        <div class="alert-body">
            <strong>Action failed</strong>
            <p>{{ session('error') }}</p>
        </div>
        <button type="button" class="alert-close" aria-label="Dismiss error">&times;</button>
    </div>
@endif

@if (session('info'))
    <div class="alert alert-info" role="status" data-dismissible>
        <div class="alert-body">
            <strong>Notice</strong>
            <p>{{ session('info') }}</p>
        </div>
        <button type="button" class="alert-close" aria-label="Dismiss notification">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert" data-dismissible>
        <div class="alert-body">
            <strong>Please review the highlighted fields</strong>
            <ul class="alert-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="alert-close" aria-label="Dismiss alert">&times;</button>
    </div>
@endif
