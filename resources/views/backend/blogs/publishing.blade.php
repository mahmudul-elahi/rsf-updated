{{-- When the article goes live. Used by the create and edit forms; $blog is null on create. --}}
@php
    $blog ??= null;
    $isDraft = (bool) old('is_draft', $blog !== null && $blog->published_at === null);
@endphp

<div class="mb-3">
    <label for="published_at" class="form-label">Publish date</label>
    <input type="date" name="published_at" id="published_at"
        class="form-control @error('published_at') is-invalid @enderror"
        value="{{ old('published_at', $blog?->published_at?->toDateString()) }}">
    <small class="form-text text-muted">Leave empty to publish now. A later date keeps the article hidden until that day.</small>
    @error('published_at')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-check mb-3">
    <input type="hidden" name="is_draft" value="0">
    <input type="checkbox" class="form-check-input" name="is_draft" value="1" id="is_draft" @checked($isDraft)>
    <label class="form-check-label" for="is_draft">Save as a draft (hidden from the website)</label>
</div>
