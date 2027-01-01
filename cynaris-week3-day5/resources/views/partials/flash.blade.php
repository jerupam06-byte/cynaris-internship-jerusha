@if (session('success'))
    <div class="alert alert-success" role="status" data-flash>
        <div class="alert-body">
            <span class="alert-icon" aria-hidden="true">&#10003;</span>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" class="alert-close" aria-label="Dismiss notification" data-dismiss-flash>&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert" data-flash>
        <div class="alert-body">
            <span class="alert-icon" aria-hidden="true">!</span>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" class="alert-close" aria-label="Dismiss notification" data-dismiss-flash>&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <div class="alert-body">
            <span class="alert-icon" aria-hidden="true">!</span>
            <div>
                <strong>Please fix {{ $errors->count() }} {{ Str::plural('issue', $errors->count()) }} before continuing:</strong>
                <ul class="alert-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
