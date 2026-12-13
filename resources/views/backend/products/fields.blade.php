<div class="mb-3">
    <label for="category" class="form-label">Group on the products page</label>
    <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
        <option value="">Other solutions</option>
        @foreach (\App\Enums\ProductCategory::cases() as $category)
            <option value="{{ $category->value }}" @selected(old('category', $product?->category?->value) === $category->value)>{{ $category->label() }}</option>
        @endforeach
    </select>
    @error('category')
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
    <small class="form-text text-muted">Shown beside the topics of the product page, in this order. Up to 6 images per upload, 2 MB each.</small>
    @if ($errors->has('gallery') || $errors->has('gallery.*'))
        <div class="invalid-feedback">{{ $errors->first('gallery') ?: $errors->first('gallery.*') }}</div>
    @endif
</div>

<fieldset class="mb-3">
    <legend class="form-label fs-6">Questions and answers</legend>
    @for ($i = 0; $i < 3; $i++)
        <div class="row g-2 mb-2">
            <div class="col-md-4">
                <input type="text" name="faq[{{ $i }}][question]" dir="rtl" placeholder="Question" aria-label="Question {{ $i + 1 }}"
                    class="form-control @error("faq.$i.question") is-invalid @enderror"
                    value="{{ old("faq.$i.question", $product?->faq[$i]['question'] ?? '') }}">
                @error("faq.$i.question")
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-8">
                <textarea name="faq[{{ $i }}][answer]" dir="rtl" rows="2" placeholder="Answer" aria-label="Answer {{ $i + 1 }}"
                    class="form-control @error("faq.$i.answer") is-invalid @enderror">{{ old("faq.$i.answer", $product?->faq[$i]['answer'] ?? '') }}</textarea>
                @error("faq.$i.answer")
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    @endfor
</fieldset>

