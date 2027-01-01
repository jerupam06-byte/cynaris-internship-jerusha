<div class="form-grid">
    <div class="form-group form-group-full">
        <div class="label-row">
            <label for="title" class="form-label">Post Title <span class="required-mark">*</span></label>
            <span class="char-count" data-counter-for="title" data-max="150">0 / 150</span>
        </div>
        <input
            id="title"
            name="title"
            type="text"
            value="{{ old('title', $post->title) }}"
            class="form-control @error('title') is-invalid @enderror"
            placeholder="e.g., Building Maintainable RESTful APIs in Laravel"
            maxlength="200"
            aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
            @error('title') aria-describedby="title-error" @enderror
        >
        <p class="form-hint">Required, 5–150 characters, must be unique across all posts.</p>
        @error('title')
            <p id="title-error" class="field-error" role="alert">{{ $message }}</p>
        @enderror
        @error('slug')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="author" class="form-label">Author Name <span class="required-mark">*</span></label>
        <input
            id="author"
            name="author"
            type="text"
            value="{{ old('author', $post->author) }}"
            class="form-control @error('author') is-invalid @enderror"
            placeholder="e.g., Jerusha Pamella Felix"
            maxlength="120"
            aria-invalid="{{ $errors->has('author') ? 'true' : 'false' }}"
            @error('author') aria-describedby="author-error" @enderror
        >
        <p class="form-hint">Required, 2–100 characters.</p>
        @error('author')
            <p id="author-error" class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="category" class="form-label">Category <span class="required-mark">*</span></label>
        <select
            id="category"
            name="category"
            class="form-control @error('category') is-invalid @enderror"
            aria-invalid="{{ $errors->has('category') ? 'true' : 'false' }}"
            @error('category') aria-describedby="category-error" @enderror
        >
            <option value="">Select a category...</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(old('category', $post->category) === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        <p class="form-hint">Choose the primary topic for this article.</p>
        @error('category')
            <p id="category-error" class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group form-group-full">
        <div class="label-row">
            <label for="excerpt" class="form-label">Summary Excerpt <span class="optional-tag">(Optional)</span></label>
            <span class="char-count" data-counter-for="excerpt" data-max="255">0 / 255</span>
        </div>
        <textarea
            id="excerpt"
            name="excerpt"
            rows="2"
            class="form-control @error('excerpt') is-invalid @enderror"
            placeholder="Brief summary displayed on blog cards. Leave blank to auto-generate from the content."
            maxlength="300"
            aria-invalid="{{ $errors->has('excerpt') ? 'true' : 'false' }}"
            @error('excerpt') aria-describedby="excerpt-error" @enderror
        >{{ old('excerpt', $post->excerpt) }}</textarea>
        <p class="form-hint">Optional. If provided, must be 10–255 characters.</p>
        @error('excerpt')
            <p id="excerpt-error" class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group form-group-full">
        <div class="label-row">
            <label for="body" class="form-label">Post Content <span class="required-mark">*</span></label>
            <span class="char-count" data-counter-for="body" data-max="10000">0 / 10000</span>
        </div>
        <textarea
            id="body"
            name="body"
            rows="10"
            class="form-control form-textarea-lg @error('body') is-invalid @enderror"
            placeholder="Write the full blog post here. Blank lines separate paragraphs."
            aria-invalid="{{ $errors->has('body') ? 'true' : 'false' }}"
            @error('body') aria-describedby="body-error" @enderror
        >{{ old('body', $post->body) }}</textarea>
        <p class="form-hint">Required, 20–10,000 characters. Separate paragraphs with blank lines.</p>
        @error('body')
            <p id="body-error" class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <span class="form-label">Publication Status <span class="required-mark">*</span></span>
        <div class="radio-group" role="radiogroup" aria-label="Publication status">
            @foreach ($statuses as $value => $label)
                <label class="radio-card">
                    <input
                        type="radio"
                        name="status"
                        value="{{ $value }}"
                        @checked(old('status', $post->status ?: 'published') === $value)
                    >
                    <span class="radio-card-content">
                        <strong>{{ $label }}</strong>
                        <small>{{ $value === 'published' ? 'Visible in the public blog feed' : 'Saved privately as a work in progress' }}</small>
                    </span>
                </label>
            @endforeach
        </div>
        @error('status')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>
</div>
