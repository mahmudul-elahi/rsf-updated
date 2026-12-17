{{-- The fields of a menu item, shared by the "Add a menu item" panel and the edit page. --}}
@once
    <style>
        .menu-visibility {
            display: grid;
            gap: 0.75rem;
        }

        .menu-visibility legend {
            float: none;
            margin-bottom: 0.25rem;
        }

        .menu-switch {
            margin: 0;
        }

        .menu-switch .form-check-label {
            font-weight: 500;
        }

        .menu-switch small {
            font-weight: 400;
        }
    </style>
@endonce

@php
    $selectedType = old('type', $menu?->type ?? 'page');
    $locksParent = $menu !== null && $menu->children->isNotEmpty();
@endphp

<div class="mb-3">
    <label class="form-label" for="menu-name">Label</label>
    <input type="text" name="name" id="menu-name" class="form-control @error('name') is-invalid @enderror" required
        maxlength="255" placeholder="What visitors see, e.g. אודות" value="{{ old('name', $menu?->name) }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label" for="menu-type">Links to</label>
    <select name="type" id="menu-type" class="form-select @error('type') is-invalid @enderror" required data-menu-type>
        <optgroup label="A page you made">
            @foreach (['page', 'product', 'project', 'blog'] as $type)
                <option value="{{ $type }}" @selected($selectedType === $type)>{{ \App\Models\Menu::LINK_TYPES[$type] }}</option>
            @endforeach
        </optgroup>
        <optgroup label="A built-in page">
            @foreach (['home', 'products', 'projects', 'blogs', 'contact', 'accessibility'] as $type)
                <option value="{{ $type }}" @selected($selectedType === $type)>{{ \App\Models\Menu::LINK_TYPES[$type] }}</option>
            @endforeach
        </optgroup>
        <optgroup label="Anything else">
            <option value="custom" @selected($selectedType === 'custom')>{{ \App\Models\Menu::LINK_TYPES['custom'] }}</option>
        </optgroup>
    </select>
</div>

<div class="mb-3" data-menu-target-field hidden>
    <label class="form-label" for="menu-type-id" data-menu-target-label>Choose</label>
    <select name="type_id" id="menu-type-id" class="form-select @error('type_id') is-invalid @enderror" data-menu-target
        data-options="{{ json_encode($linkOptions) }}" data-selected="{{ old('type_id', $menu?->type_id) }}"></select>
    @error('type_id')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
    <div class="form-text" data-menu-target-empty hidden>Nothing to choose yet. Create one first, then come back.</div>
</div>

<div class="mb-3" data-menu-url-field hidden>
    <label class="form-label" for="menu-url">Address</label>
    <input type="text" name="url" id="menu-url" class="form-control @error('url') is-invalid @enderror" dir="ltr"
        maxlength="255" placeholder="/pages/about or https://…" value="{{ old('url', $menu?->type === 'custom' ? $menu?->getRawOriginal('url') : null) }}">
    @error('url')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">Use # for a top item that only opens its sub-items.</div>
</div>

<div class="mb-3">
    <label class="form-label" for="menu-parent">Place it</label>
    <select name="parent_id" id="menu-parent" class="form-select @error('parent_id') is-invalid @enderror" @disabled($locksParent)>
        <option value="">At the top level</option>
        @foreach ($parentOptions as $parentOption)
            <option value="{{ $parentOption->id }}" @selected((string) old('parent_id', $menu?->parent_id) === (string) $parentOption->id)>
                Under “{{ $parentOption->name }}”
            </option>
        @endforeach
    </select>
    @error('parent_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @if ($locksParent)
        <div class="form-text">This item has sub-items, so it stays at the top level.</div>
    @endif
</div>

<fieldset class="menu-visibility mb-4">
    <legend class="form-label">Show it</legend>
    @foreach ([
        'show_in_header' => ['Top menu', 'In the bar at the top of every page', $menu?->show_in_header ?? true],
        'show_in_footer' => ['Footer', 'In the links at the bottom of every page', $menu?->show_in_footer ?? false],
        'is_active' => ['Turned on', 'Turn off to hide it everywhere without deleting it', $menu?->is_active ?? true],
    ] as $field => [$label, $hint, $default])
        <input type="hidden" name="{{ $field }}" value="0">
        <div class="form-check form-switch menu-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="{{ $field }}" id="menu-{{ $field }}" value="1"
                @checked(old($field, $default))>
            <label class="form-check-label" for="menu-{{ $field }}">
                {{ $label }}
                <small class="d-block text-muted">{{ $hint }}</small>
            </label>
        </div>
    @endforeach
</fieldset>

@once
    @push('scripts')
        <script>
            document.querySelectorAll('[data-menu-type]').forEach(function (typeSelect) {
                var form = typeSelect.form;
                var targetField = form.querySelector('[data-menu-target-field]');
                var targetSelect = form.querySelector('[data-menu-target]');
                var targetLabel = form.querySelector('[data-menu-target-label]');
                var targetEmpty = form.querySelector('[data-menu-target-empty]');
                var urlField = form.querySelector('[data-menu-url-field]');
                var options = JSON.parse(targetSelect.dataset.options);
                var selected = targetSelect.dataset.selected;
                var labels = { page: 'Which page', product: 'Which product', project: 'Which project', blog: 'Which article' };

                function sync() {
                    var type = typeSelect.value;
                    var items = options[type];

                    targetField.hidden = !items;
                    targetSelect.disabled = !items;
                    urlField.hidden = type !== 'custom';
                    urlField.querySelector('input').required = type === 'custom';

                    if (!items) {
                        return;
                    }

                    targetLabel.textContent = labels[type];
                    targetSelect.replaceChildren();
                    targetEmpty.hidden = items.length > 0;
                    items.forEach(function (item) {
                        var option = new Option(item.label, item.id, false, String(item.id) === String(selected));
                        option.dir = 'auto';
                        targetSelect.add(option);
                    });
                }

                typeSelect.addEventListener('change', sync);
                sync();
            });
        </script>
    @endpush
@endonce
