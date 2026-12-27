{{-- Adds or edits a link. The script fills it in, and opens it again with the errors when a link was rejected. --}}
<div class="modal fade menu-dialog" id="menu-dialog" tabindex="-1" aria-labelledby="menu-dialog-title" aria-hidden="true"
    data-store-url="{{ route('menus.store') }}"
    @if ($errors->any()) data-reopen="{{ json_encode(['menu' => old('menu'), 'location' => old('location'), 'name' => old('name'), 'type' => old('type'), 'typeId' => old('type_id'), 'url' => old('url'), 'parentId' => old('parent_id')]) }}" @endif>
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" action="{{ route('menus.store') }}">
            @csrf
            <input type="hidden" name="_method" value="POST">
            <input type="hidden" name="menu">
            <input type="hidden" name="location">
            <input type="hidden" name="type">
            <input type="hidden" name="type_id">

            <div class="modal-header">
                <h3 class="modal-title h5 mb-0" id="menu-dialog-title">Add a link</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="menu-link">Links to</label>
                    <select id="menu-link" @class(['form-select', 'is-invalid' => $errors->hasAny(['type', 'type_id'])]) required>
                        <option value="" data-type="">Choose…</option>
                        @foreach ($linkOptions as $group => $options)
                            @if ($options !== [])
                                <optgroup label="{{ $group }}">
                                    @foreach ($options as $option)
                                        <option value="{{ $loop->parent->index }}-{{ $loop->index }}" data-type="{{ $option['type'] }}" data-type-id="{{ $option['id'] ?? '' }}"
                                            data-url="{{ $option['url'] ?? '' }}" data-name="{{ $option['name'] }}">{{ $option['label'] }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                        <optgroup label="Something else">
                            <option value="address" data-type="custom">Another address…</option>
                            <option value="none" data-type="custom" data-url="#">Nothing, it only opens its sub-items</option>
                        </optgroup>
                    </select>
                    @foreach (['type', 'type_id'] as $field)
                        @error($field)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endforeach
                </div>

                <div class="mb-3" data-menu-address hidden>
                    <label class="form-label" for="menu-url">Address</label>
                    <input type="text" name="url" id="menu-url" @class(['form-control', 'is-invalid' => $errors->has('url')]) dir="ltr" maxlength="255" placeholder="https://… or /contact">
                    @error('url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="menu-name">Text visitors see</label>
                    <input type="text" name="name" id="menu-name" @class(['form-control', 'is-invalid' => $errors->has('name')]) dir="auto" maxlength="255" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div data-menu-place>
                    <label class="form-label" for="menu-parent">Where in the top menu</label>
                    <select name="parent_id" id="menu-parent" @class(['form-select', 'is-invalid' => $errors->has('parent_id')])></select>
                    @error('parent_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text" data-menu-place-locked hidden>It has sub-items, so it stays in the bar itself.</div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-gray-500" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-gray-800" data-menu-submit>Add link</button>
            </div>
        </form>
    </div>
</div>
