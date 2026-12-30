@php
    $isEdit = isset($product) && $product->exists;
@endphp

<div class="form-row-2">
    <div class="form-group">
        <label for="name">Product Name <span class="required-mark" aria-hidden="true">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $isEdit ? $product->name : '') }}"
            placeholder="e.g., Mechanical Developer Keyboard"
            maxlength="150"
            required
            class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
        >
        @error('name')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="category">Category <span class="required-mark" aria-hidden="true">*</span></label>
        <input
            type="text"
            id="category"
            name="category"
            list="category-suggestions"
            value="{{ old('category', $isEdit ? $product->category : '') }}"
            placeholder="Choose or type a category"
            maxlength="100"
            required
            class="{{ $errors->has('category') ? 'is-invalid' : '' }}"
        >
        <datalist id="category-suggestions">
            @foreach ($categories as $category)
                <option value="{{ $category->name }}">
            @endforeach
        </datalist>
        <p class="field-hint">Select an existing category or enter a new one to link automatically.</p>
        @error('category')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="price">Price (INR ₹) <span class="required-mark" aria-hidden="true">*</span></label>
    <input
        type="number"
        id="price"
        name="price"
        step="0.01"
        min="0.01"
        max="9999999.99"
        value="{{ old('price', $isEdit ? $product->price : '') }}"
        placeholder="e.g., 1499.00"
        required
        class="{{ $errors->has('price') ? 'is-invalid' : '' }}"
    >
    @error('price')
        <p class="field-error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <div class="label-row">
        <label for="description">Description</label>
        <span class="char-counter" id="char-counter" data-target="description" data-max="2000">0 / 2000</span>
    </div>
    <textarea
        id="description"
        name="description"
        rows="5"
        maxlength="2000"
        placeholder="Describe key features, specifications, or intended use..."
        class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
    >{{ old('description', $isEdit ? $product->description : '') }}</textarea>
    @error('description')
        <p class="field-error" role="alert">{{ $message }}</p>
    @enderror
</div>
