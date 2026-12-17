{{-- One item in the menu builder; a top-level item also holds the list of its sub-items. --}}
<li class="menu-row {{ $menu->is_active ? '' : 'is-off' }}" data-id="{{ $menu->id }}">
    <div class="menu-row-main">
        <button type="button" class="menu-handle" aria-label="Drag {{ $menu->name }} to move it" title="Drag to move">
            <i class="bi bi-grip-vertical" aria-hidden="true"></i>
        </button>

        <div class="menu-row-text">
            <a href="{{ route('menus.edit', $menu) }}" class="menu-row-name" dir="auto">{{ $menu->name }}</a>
            <span class="menu-row-link">
                <span class="menu-row-type">{{ $menu->linkTypeLabel() }}</span>
                <span class="menu-row-url" dir="ltr">{{ $menu->displayUrl() }}</span>
            </span>
        </div>

        <div class="menu-row-flags">
            @if (! $menu->is_active)
                <span class="menu-flag is-off">Turned off</span>
            @else
                @if ($menu->show_in_header)
                    <span class="menu-flag is-top">Top menu</span>
                @endif
                @if ($menu->show_in_footer)
                    <span class="menu-flag is-footer">Footer</span>
                @endif
                @if (! $menu->show_in_header && ! $menu->show_in_footer)
                    <span class="menu-flag is-off">Not shown</span>
                @endif
            @endif
        </div>

        <x-admin.row-actions :edit="route('menus.edit', $menu)" :delete="route('menus.destroy', $menu)"
            confirm="Delete “{{ $menu->name }}”{{ $menu->children->isNotEmpty() ? ' and its sub-items' : '' }}?">
            <button type="button" class="dropdown-item" data-menu-move="up">
                <i class="bi bi-arrow-up" aria-hidden="true"></i> Move up
            </button>
            <button type="button" class="dropdown-item" data-menu-move="down">
                <i class="bi bi-arrow-down" aria-hidden="true"></i> Move down
            </button>
            <button type="button" class="dropdown-item" data-menu-move="nest">
                <i class="bi bi-arrow-return-right" aria-hidden="true"></i> Put under the item above
            </button>
            <button type="button" class="dropdown-item" data-menu-move="unnest">
                <i class="bi bi-arrow-bar-left" aria-hidden="true"></i> Move to the top level
            </button>
        </x-admin.row-actions>
    </div>

    @if ($depth === 0)
        <ul class="menu-children" aria-label="Sub-items of {{ $menu->name }}">@foreach ($menu->children as $child)@include('backend.menus.menu-item', ['menu' => $child, 'depth' => 1])@endforeach</ul>
    @endif
</li>
