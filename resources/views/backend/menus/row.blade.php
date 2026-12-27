{{-- One link. Sub-items are rows of the same list with a depth of 1, right after the link they belong to. --}}
@php
    $opens = match (true) {
        $link->isBroken() => 'Broken: what it linked to was deleted',
        $link->url === '#' => 'Opens its sub-items',
        $link->type === 'custom' => $link->displayUrl(),
        default => $link->linkTypeLabel().': '.$link->displayUrl(),
    };
@endphp
<li @class(['menu-row', 'is-off' => ! $link->is_active]) data-id="{{ $link->id }}" data-depth="{{ $depth }}"
    data-name="{{ $link->name }}" data-type="{{ $link->type }}" data-type-id="{{ $link->type_id }}" data-url="{{ $link->getRawOriginal('url') }}"
    data-update-url="{{ route('menus.update', $link) }}" data-visibility-url="{{ route('menus.visibility', $link) }}">
    <button type="button" class="menu-handle" aria-label="Drag “{{ $link->name }}” to move it" title="Drag to move" tabindex="-1">
        <i class="bi bi-grip-vertical" aria-hidden="true"></i>
    </button>

    <div class="overflow-hidden">
        <button type="button" class="menu-name" data-menu-edit title="Edit “{{ $link->name }}”"><bdi>{{ $link->name }}</bdi></button>
        <span @class(['menu-target', 'is-broken' => $link->isBroken()])><bdi>{{ $opens }}</bdi></span>
    </div>

    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" role="switch" data-menu-visible aria-label="Show “{{ $link->name }}” on the website"
            title="Show on the website" autocomplete="off" @checked($link->is_active)>
    </div>

    <x-admin.row-actions :delete="route('menus.destroy', $link)" confirm="Delete “{{ $link->name }}”?">
        <button type="button" class="dropdown-item" data-menu-edit>
            <i class="bi bi-pencil" aria-hidden="true"></i> Edit
        </button>
        <button type="button" class="dropdown-item" data-menu-move="up">
            <i class="bi bi-arrow-up" aria-hidden="true"></i> Move up
        </button>
        <button type="button" class="dropdown-item" data-menu-move="down">
            <i class="bi bi-arrow-down" aria-hidden="true"></i> Move down
        </button>
        <button type="button" class="dropdown-item" data-menu-move="nest">
            <i class="bi bi-arrow-return-right" aria-hidden="true"></i> <span>Put under “<bdi data-menu-above></bdi>”</span>
        </button>
        <button type="button" class="dropdown-item" data-menu-move="unnest">
            <i class="bi bi-arrow-bar-left" aria-hidden="true"></i> <span>Take out of “<bdi data-menu-above></bdi>”</span>
        </button>
        @if ($link->url !== '#')
            <form action="{{ route('menus.copy', $link) }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="bi bi-copy" aria-hidden="true"></i> Copy to the {{ mb_strtolower($link->location()->other()->label()) }}
                </button>
            </form>
        @endif
    </x-admin.row-actions>
</li>
