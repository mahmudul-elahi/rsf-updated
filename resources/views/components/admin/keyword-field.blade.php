{{--
    Keywords shown as tags: Enter or a comma adds one. The form still sends one comma-separated text, and without
    JavaScript the field stays a normal text box. Behaviour: public/backend/js/keyword-field.js
--}}
@props([
    'name' => 'meta_keyword',
    'label' => 'Meta Keywords',
    'value' => null,
    'max' => null,
])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input type="text" name="{{ $name }}" id="{{ $name }}" class="form-control @error($name) is-invalid @enderror"
        value="{{ old($name, $value) }}" aria-describedby="{{ $name }}-help" autocomplete="off" data-keyword-field @if ($max) maxlength="{{ $max }}" @endif>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <small id="{{ $name }}-help" class="form-text text-muted">{{ $slot }} Press Enter or type a comma after each keyword.</small>
</div>
