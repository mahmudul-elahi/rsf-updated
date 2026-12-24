<fieldset class="mb-3">
    <legend class="form-label fs-6">{{ $legend }}</legend>
    @php($relatedOptions = \App\View\ContentLink::options($types))
    <div class="row g-2">
        @for ($i = 0; $i < $count; $i++)
            <div class="col-md-6">
                <select name="related_items[]" class="form-select" aria-label="Related item {{ $i + 1 }}">
                    <option value="">None</option>
                    @foreach ($relatedOptions as $group => $options)
                        <optgroup label="{{ $group }}">
                            @foreach ($options as $key => $title)
                                <option value="{{ $key }}" @selected(old("related_items.$i", $selected[$i] ?? '') === $key)>{{ $title }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
        @endfor
    </div>
    <small class="form-text text-muted">{{ $hint }}</small>
    @error('related_items.*')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</fieldset>
