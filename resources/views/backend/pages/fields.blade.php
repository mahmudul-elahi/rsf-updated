@include('backend.includes.related-items', [
    'legend' => 'Products and articles beside the text',
    'hint' => 'Each is shown with its image and links to its page.',
    'types' => ['product', 'blog'],
    'count' => \App\Models\Page::RELATED_ITEMS_COUNT,
    'selected' => $page?->related_items,
])

<div class="form-check mb-3">
    <input type="hidden" name="show_contact" value="0">
    <input type="checkbox" class="form-check-input" name="show_contact" value="1" id="show_contact" @checked(old('show_contact', $page?->show_contact))>
    <label class="form-check-label" for="show_contact">Show a contact button, phone number, and email address below the text</label>
</div>

<div class="mb-3">
    <label for="redirect_to" class="form-label">Redirect this page</label>
    <select name="redirect_to" id="redirect_to" class="form-select @error('redirect_to') is-invalid @enderror">
        <option value="">No redirect</option>
        @foreach (\App\View\ContentLink::options(['page', 'blog', 'product'], $page) as $group => $options)
            <optgroup label="{{ $group }}">
                @foreach ($options as $key => $title)
                    <option value="{{ $key }}" @selected(old('redirect_to', $page?->redirect_to) === $key)>{{ $title }}</option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    <small class="form-text text-muted">Visitors and search engines are sent to the chosen address permanently (301). The text of this page is kept.</small>
    @error('redirect_to')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
