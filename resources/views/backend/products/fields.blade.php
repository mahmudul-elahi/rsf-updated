<div class="mb-3">
    <label for="product_category_id" class="form-label">Category on the products page</label>
    <select name="product_category_id" id="product_category_id" class="form-select @error('product_category_id') is-invalid @enderror">
        <option value="">Other solutions</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((int) old('product_category_id', $product?->product_category_id) === $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <small class="form-text text-muted">Add, rename, or reorder categories in <a href="{{ route('product-categories.index') }}">Product Categories</a>.</small>
    @error('product_category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="summary" class="form-label">Short sentence for the product card</label>
    <input type="text" name="summary" id="summary" dir="rtl" class="form-control @error('summary') is-invalid @enderror"
        value="{{ old('summary', $product?->summary) }}">
    <small class="form-text text-muted">What the product does and its main benefit. The start of the description is used when empty.</small>
    @error('summary')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="gallery" class="form-label">More images</label>
    @if ($product?->gallery)
        <div class="d-flex flex-wrap gap-3 mb-2">
            @foreach ($product->gallery as $image)
                <div>
                    <img src="{{ asset($image) }}" alt="" height="90" class="rounded d-block mb-1">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="remove_gallery[]" value="{{ $image }}" id="remove_gallery_{{ $loop->index }}">
                        <label class="form-check-label" for="remove_gallery_{{ $loop->index }}">Remove</label>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    <input type="file" name="gallery[]" id="gallery" multiple accept="image/*"
        class="form-control @if ($errors->has('gallery') || $errors->has('gallery.*')) is-invalid @endif">
    <small class="form-text text-muted">Shown beside the topics of the product page, in this order. Up to 6 images per upload, 10 MB each.</small>
    @if ($errors->has('gallery') || $errors->has('gallery.*'))
        <div class="invalid-feedback">{{ $errors->first('gallery') ?: $errors->first('gallery.*') }}</div>
    @endif
</div>

@include('backend.includes.questions', [
    'items' => $product?->faq,
    'hint' => 'Shown at the end of the product page.',
])
