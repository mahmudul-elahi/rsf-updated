<div class="menu-item card mb-2" data-id="{{ $menu->id }}" data-parent-id="{{ $menu->parent_id ?? '' }}">
    <div class="card-body p-3">
        <div class="d-flex flex-column flex-lg-row align-items-lg-start justify-content-between gap-2">
            <div class="d-flex align-items-start gap-3">
                <button type="button" class="btn btn-sm btn-light menu-handle mt-1" title="Drag to reorder">
                    <i class="bi bi-grip-vertical"></i>
                </button>

                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="fw-semibold">{{ $menu->name }}</span>
                        <span class="badge text-bg-primary" style="font-size:.68rem;text-transform:uppercase;letter-spacing:.03em">{{ $menu->type }}</span>

                        @if ($menu->is_active)
                            <span class="badge text-bg-success" style="font-size:.68rem">Active</span>
                        @else
                            <span class="badge text-bg-secondary" style="font-size:.68rem">Inactive</span>
                        @endif

                        @if ($menu->show_in_header)
                            <span class="badge text-bg-info" style="font-size:.68rem">Top Menu</span>
                        @endif

                        @if ($menu->show_in_footer)
                            <span class="badge text-bg-info" style="font-size:.68rem">Footer</span>
                        @endif

                        @if ($depth > 0)
                            <span class="badge text-bg-light text-muted" style="font-size:.68rem">Sub-item</span>
                        @endif
                    </div>

                    <div class="small text-muted">
                        <i class="bi bi-link-45deg me-1"></i>
                        <span class="text-truncate" style="max-width:260px;display:inline-block;vertical-align:middle">{{ $menu->url ?: '—' }}</span>
                    </div>

                    @if ($menu->children->count() > 0)
                        <div class="small text-muted mt-1">
                            <i class="bi bi-diagram-2 me-1"></i>{{ $menu->children->count() }} child {{ Str::plural('item', $menu->children->count()) }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="d-flex align-items-center gap-1 ms-auto flex-wrap">
                {{-- Indent / Outdent --}}
                @if ($depth === 0)
                    <button type="button"
                        class="btn btn-sm btn-outline-secondary indent-btn"
                        title="Make sub-item (indent right)"
                        data-id="{{ $menu->id }}">
                        <i class="bi bi-arrow-bar-right"></i>
                    </button>
                @else
                    <button type="button"
                        class="btn btn-sm btn-outline-secondary outdent-btn"
                        title="Move to top level (outdent left)"
                        data-id="{{ $menu->id }}"
                        data-parent-id="{{ $menu->parent_id }}">
                        <i class="bi bi-arrow-bar-left"></i>
                    </button>
                @endif

                <a href="{{ route('menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger delete-menu-btn">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="menu-children ms-lg-5 mt-3 ps-lg-3" data-parent-id="{{ $menu->id }}">
            <div class="menu-dropzone-hint">
                <i class="bi bi-arrow-right-short me-1"></i>Drag here or use <i class="bi bi-arrow-bar-right"></i> to nest sub-items
            </div>

            @foreach ($menu->children as $child)
                @include('backend.menus.menu-item', ['menu' => $child, 'depth' => $depth + 1])
            @endforeach
        </div>
    </div>
</div>
