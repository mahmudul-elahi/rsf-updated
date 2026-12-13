@extends('backend.master')

@section('style')
    <style>
        .menu-builder-shell {
            display: grid;
            gap: 1.5rem;
            grid-template-columns: minmax(0, 1.65fr) minmax(320px, 0.95fr);
        }

        .menu-panel {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.07), 0 1px 3px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .menu-panel-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid rgba(148, 163, 184, 0.18);
            padding: 1.25rem 1.5rem 1.1rem;
        }

        .menu-panel-body {
            padding: 1.5rem;
        }

        .menu-builder {
            min-height: 320px;
            border: 2px dashed rgba(148, 163, 184, 0.4);
            border-radius: 0.875rem;
            background: linear-gradient(180deg, rgba(248, 250, 252, 0.9), #fff 100%);
            padding: 1rem;
        }

        .menu-item {
            border: 1px solid rgba(226, 232, 240, 0.8) !important;
            border-radius: 0.75rem !important;
            background: #fff;
            transition: transform 0.12s ease, box-shadow 0.12s ease, border-color 0.12s ease;
        }

        .menu-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.1) !important;
            border-color: rgba(99, 102, 241, 0.25) !important;
        }

        .menu-handle {
            cursor: grab;
            color: #94a3b8;
            transition: color 0.12s ease;
        }

        .menu-handle:hover {
            color: #6366f1;
        }

        .menu-handle:active {
            cursor: grabbing;
        }

        .menu-children {
            border-left: 2px dashed rgba(148, 163, 184, 0.35);
            min-height: 2rem;
            border-radius: 0 0.5rem 0.5rem 0;
            padding: 4px 0;
        }

        .menu-dropzone-hint {
            border: 1px dashed rgba(148, 163, 184, 0.45);
            border-radius: 0.6rem;
            padding: 0.55rem 0.9rem;
            margin-bottom: 0.4rem;
            background: rgba(248, 250, 252, 0.85);
            font-size: 0.78rem;
            color: #94a3b8;
        }

        /* Floating hint bar shown while dragging */
        #dragHint {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 2rem;
            padding: 0.55rem 1.4rem;
            font-size: 0.82rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
            display: none;
            align-items: center;
            gap: 0.5rem;
            z-index: 9999;
            white-space: nowrap;
            transition: background 0.12s, border-color 0.12s;
        }
        #dragHint.nest { border-color: #6366f1; background: #eef2ff; color: #4338ca; }
        #dragHint.unnest { border-color: #f59e0b; background: #fffbeb; color: #b45309; }

        /* Highlight the item that will become the parent */
        .menu-item.will-become-parent > .card-body {
            outline: 2px solid #6366f1;
            border-radius: 0.75rem;
        }

        .menu-empty-state {
            min-height: 280px;
            border: 2px dashed rgba(148, 163, 184, 0.4);
            border-radius: 0.875rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2.5rem 2rem;
            background: radial-gradient(ellipse at top, rgba(219, 234, 254, 0.5), rgba(255, 255, 255, 1) 70%);
        }

        .menu-empty-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #e0e7ff, #dbeafe);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .sortable-ghost {
            opacity: 0.4;
            background: #f1f5f9 !important;
        }

        .type-badge {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            padding: 0.2em 0.55em;
            border-radius: 0.4rem;
            text-transform: uppercase;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.875rem;
            color: #374151;
            margin-bottom: 0.375rem;
        }

        .stats-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 2rem;
            padding: 0.3rem 0.75rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: #475569;
        }

        .stats-pill .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #6366f1;
        }

        @media (max-width: 991.98px) {
            .menu-builder-shell {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div class="d-block mb-4 mb-md-0">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}"><i class="bi bi-house-door"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Menu Builder</li>
                </ol>
            </nav>
            <h2 class="h4 mb-1">Menu Builder</h2>
            <p class="mb-0 text-muted small">Manage your website navigation with drag-and-drop ordering.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-check-circle-fill text-success"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <div class="fw-semibold mb-2"><i class="bi bi-exclamation-triangle-fill me-1"></i>Menu item could not be saved.</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $countMenus = function ($items) use (&$countMenus) {
            return $items->sum(fn($item) => 1 + $countMenus($item->children));
        };
        $totalMenuItems = $countMenus($menus);
    @endphp

    <div class="menu-builder-shell">

        {{-- Left: menu structure --}}
        <div>
            <div class="card menu-panel mb-4">
                <div class="menu-panel-header d-flex flex-column flex-md-row justify-content-between gap-3 align-items-md-center">
                    <div>
                        <h5 class="mb-1 fw-semibold">Menu Structure</h5>
                        <p class="text-muted small mb-0">Drag items to reorder or nest them to create dropdowns.</p>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <span class="stats-pill"><span class="dot"></span>Top-level: {{ $menus->count() }}</span>
                        <span class="stats-pill"><span class="dot" style="background:#10b981"></span>Total: {{ $totalMenuItems }}</span>
                    </div>
                </div>
                <div class="menu-panel-body">
                    <div class="menu-builder" id="menuBuilder">
                        @forelse($menus as $menu)
                            @include('backend.menus.menu-item', ['menu' => $menu, 'depth' => 0])
                        @empty
                            <div class="menu-empty-state">
                                <div class="menu-empty-icon">
                                    <i class="bi bi-diagram-3 fs-2 text-primary"></i>
                                </div>
                                <h5 class="mb-2 fw-semibold">No menu items yet</h5>
                                <p class="text-muted mb-2 small">Use the panel on the right to add your first item.<br>Then drag items here to build dropdowns and reorder them.</p>
                                <div class="small text-muted opacity-75">Suggested start: Home &bull; Blogs &bull; Products &bull; Projects &bull; Contact</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: add form --}}
        <div>
            <div class="card menu-panel mb-4">
                <div class="menu-panel-header">
                    <h5 class="mb-1 fw-semibold">Add Menu Item</h5>
                    <p class="text-muted small mb-0">Create a new navigation item and place it in the tree.</p>
                </div>
                <div class="menu-panel-body">
                    <form action="{{ route('menus.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Label</label>
                            <input type="text" name="name" class="form-control" required
                                placeholder="e.g. Home, About Us…" value="{{ old('name') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Link Type</label>
                            <select name="type" id="menuType" class="form-select" required>
                                <optgroup label="Pages">
                                    <option value="home" @selected(old('type') === 'home')>Home</option>
                                    <option value="products" @selected(old('type') === 'products')>Products Listing</option>
                                    <option value="projects" @selected(old('type') === 'projects')>Projects Listing</option>
                                    <option value="blogs" @selected(old('type') === 'blogs')>Blogs Listing</option>
                                    <option value="contact" @selected(old('type') === 'contact')>Contact</option>
                                    <option value="accessibility" @selected(old('type') === 'accessibility')>Accessibility</option>
                                    <option value="page" @selected(old('type') === 'page')>Dynamic Page</option>
                                </optgroup>
                                <optgroup label="Single Items">
                                    <option value="product" @selected(old('type') === 'product')>Single Product</option>
                                    <option value="project" @selected(old('type') === 'project')>Single Project</option>
                                    <option value="blog" @selected(old('type') === 'blog')>Single Blog Post</option>
                                </optgroup>
                                <optgroup label="Other">
                                    <option value="custom" @selected(old('type', 'custom') === 'custom')>Custom URL</option>
                                </optgroup>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="typeIdField">
                            <label class="form-label" id="typeIdLabel">Select</label>
                            <select name="type_id" id="typeIdSelect" class="form-select"></select>
                        </div>

                        <div class="mb-3 d-none" id="urlField">
                            <label class="form-label">Custom URL</label>
                            <input type="text" name="url" class="form-control" placeholder="/custom-url"
                                value="{{ old('url') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Parent Item</label>
                            <select name="parent_id" class="form-select">
                                <option value="">— None (Top Level) —</option>
                                @foreach ($menus as $parentMenu)
                                    <option value="{{ $parentMenu->id }}" @selected((string) old('parent_id') === (string) $parentMenu->id)>
                                        {{ $parentMenu->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <input type="hidden" name="is_active" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                    value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="hidden" name="show_in_header" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="show_in_header" id="show_in_header"
                                    value="1" {{ old('show_in_header', '1') ? 'checked' : '' }}>
                                <label class="form-check-label" for="show_in_header">Show in Top Menu</label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <input type="hidden" name="show_in_footer" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="show_in_footer" id="show_in_footer"
                                    value="1" {{ old('show_in_footer') ? 'checked' : '' }}>
                                <label class="form-check-label" for="show_in_footer">Show in Footer</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gray-800 w-100">
                            <i class="bi bi-plus-lg me-1"></i>Add Menu Item
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Floating drag hint bar --}}
    <div id="dragHint">
        <i class="bi bi-arrows-move"></i>
        <span id="dragHintText">↕ reorder &nbsp;·&nbsp; drag <strong>right</strong> to nest &nbsp;·&nbsp; drag <strong>left</strong> to un-nest</span>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* ── Form type selector ── */
            const menuType     = document.getElementById('menuType');
            const typeIdField  = document.getElementById('typeIdField');
            const typeIdSelect = document.getElementById('typeIdSelect');
            const typeIdLabel  = document.getElementById('typeIdLabel');
            const urlField     = document.getElementById('urlField');
            const selectedTypeId = @json(old('type_id'));
            const pages    = @json($pages->toArray());
            const products = @json($products->toArray());
            const projects = @json($projects->toArray());
            const blogs    = @json($blogs->toArray());

            function syncTypeFields(type) {
                typeIdSelect.innerHTML = '';
                if (['page', 'product', 'project', 'blog'].includes(type)) {
                    typeIdField.classList.remove('d-none');
                    urlField.classList.add('d-none');
                    const map = {
                        page:    { label: 'Select Page',      items: pages,    key: 'title' },
                        product: { label: 'Select Product',   items: products, key: 'heading' },
                        project: { label: 'Select Project',   items: projects, key: 'title' },
                        blog:    { label: 'Select Blog Post',  items: blogs,    key: 'heading' },
                    };
                    const cfg = map[type];
                    typeIdLabel.textContent = cfg.label;
                    cfg.items.forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.id;
                        opt.textContent = item[cfg.key] || item.title || item.heading;
                        opt.selected = String(selectedTypeId) === String(item.id);
                        typeIdSelect.appendChild(opt);
                    });
                } else if (type === 'custom') {
                    typeIdField.classList.add('d-none');
                    urlField.classList.remove('d-none');
                } else {
                    typeIdField.classList.add('d-none');
                    urlField.classList.add('d-none');
                }
            }
            menuType.addEventListener('change', function () { syncTypeFields(this.value); });
            syncTypeFields(menuType.value);

            /* ── Drag-and-drop with horizontal nest/unnest ──────────────────────────
             *
             * How nesting works (same as WordPress menu builder):
             *   • Drag UP / DOWN  → reorder at the same level
             *   • Drag RIGHT 70px → nest under the item directly above
             *   • Drag LEFT  70px → move back to top level
             *
             * The floating hint bar at the bottom guides the user in real time.
             * ─────────────────────────────────────────────────────────────────────── */
            const menuBuilder = document.getElementById('menuBuilder');
            if (!menuBuilder || typeof Sortable === 'undefined') { return; }

            const NEST_THRESHOLD = 70; // px
            const dragHint     = document.getElementById('dragHint');
            const dragHintText = document.getElementById('dragHintText');
            let mouseX = 0;
            let dragStartX = 0;

            // Track mouse / touch position globally
            document.addEventListener('mousemove', e => { mouseX = e.clientX; });
            document.addEventListener('touchmove', e => {
                if (e.touches.length) mouseX = e.touches[0].clientX;
            }, { passive: true });

            function showHint(delta) {
                dragHint.style.display = 'flex';
                if (delta > NEST_THRESHOLD) {
                    dragHint.className = 'nest';
                    dragHintText.innerHTML = '<i class="bi bi-arrow-right-circle-fill me-1"></i> Release to nest under the item above';
                } else if (delta < -NEST_THRESHOLD) {
                    dragHint.className = 'unnest';
                    dragHintText.innerHTML = '<i class="bi bi-arrow-left-circle-fill me-1"></i> Release to move to top level';
                } else {
                    dragHint.className = '';
                    dragHintText.innerHTML = '↕&nbsp; reorder &nbsp;·&nbsp; drag <strong>right</strong> to nest &nbsp;·&nbsp; drag <strong>left</strong> to un-nest';
                }
            }

            function hideHint() {
                dragHint.style.display = 'none';
                dragHint.className = '';
                document.querySelectorAll('.will-become-parent').forEach(el => el.classList.remove('will-become-parent'));
            }

            function prevMenuSibling(el) {
                let s = el.previousElementSibling;
                while (s && !s.classList.contains('menu-item')) { s = s.previousElementSibling; }
                return s;
            }

            function makeSortable(container) {
                if (container._s) { return; }
                container._s = true;

                new Sortable(container, {
                    group: 'nested',
                    animation: 150,
                    handle: '.menu-handle',
                    draggable: '.menu-item',
                    ghostClass: 'sortable-ghost',
                    fallbackOnBody: true,

                    onStart() {
                        dragStartX = mouseX;
                        showHint(0);
                    },

                    onMove() {
                        const delta = mouseX - dragStartX;
                        showHint(delta);

                        // Highlight which item will become the parent
                        document.querySelectorAll('.will-become-parent').forEach(el => el.classList.remove('will-become-parent'));
                        if (delta > NEST_THRESHOLD) {
                            const ghost = document.querySelector('.sortable-ghost');
                            if (ghost) {
                                const prev = prevMenuSibling(ghost);
                                if (prev) { prev.classList.add('will-become-parent'); }
                            }
                        }
                    },

                    onEnd(evt) {
                        const delta = mouseX - dragStartX;
                        hideHint();

                        // Re-init any containers that may have been created
                        document.querySelectorAll('.menu-children').forEach(makeSortable);
                        refreshDropzones();

                        const id = evt.item.dataset.id;

                        if (delta > NEST_THRESHOLD) {
                            // Nest under the item now above in the DOM
                            const prev = prevMenuSibling(evt.item);
                            if (prev) {
                                moveItem(id, prev.dataset.id);
                                return;
                            }
                        } else if (delta < -NEST_THRESHOLD) {
                            // Move to top level
                            moveItem(id, null);
                            return;
                        }

                        // Normal reorder — save current DOM order
                        saveOrder();
                    },
                });
            }

            document.querySelectorAll('#menuBuilder, .menu-children').forEach(makeSortable);
            refreshDropzones();

            /* ── Indent / Outdent buttons (alternative to drag) ── */
            document.addEventListener('click', function (e) {
                const indentBtn  = e.target.closest('.indent-btn');
                const outdentBtn = e.target.closest('.outdent-btn');

                if (indentBtn) {
                    const item = indentBtn.closest('.menu-item');
                    let prev = item.previousElementSibling;
                    while (prev && !prev.classList.contains('menu-item')) { prev = prev.previousElementSibling; }
                    if (!prev) { showToast('No item above to nest under. Reorder first.', 'warning'); return; }
                    moveItem(item.dataset.id, prev.dataset.id);
                }

                if (outdentBtn) {
                    moveItem(e.target.closest('.menu-item').dataset.id, null);
                }
            });

            /* ── Delete confirm ── */
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.delete-menu-btn');
                if (btn && !confirm('Delete this item and all its children?')) { e.preventDefault(); }
            });

            /* ── API helpers ── */
            function moveItem(itemId, newParentId) {
                fetch('{{ route('menus.reorder') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ items: [{ id: itemId, parent_id: newParentId, order: 999 }] })
                }).then(() => window.location.reload());
            }

            function saveOrder() {
                fetch('{{ route('menus.reorder') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ items: serializeMenu(menuBuilder) })
                }).then(() => window.location.reload());
            }

            function serializeMenu(container, parentId = null) {
                return Array.from(container.children)
                    .filter(el => el.classList.contains('menu-item'))
                    .flatMap((el, i) => {
                        const cc = el.querySelector(':scope > .card-body > .menu-children');
                        const item = { id: el.dataset.id, parent_id: parentId, order: i + 1 };
                        return cc ? [item, ...serializeMenu(cc, el.dataset.id)] : [item];
                    });
            }

            function refreshDropzones() {
                document.querySelectorAll('.menu-children').forEach(c => {
                    const hint = c.querySelector(':scope > .menu-dropzone-hint');
                    const hasItems = Array.from(c.children).some(ch => ch.classList?.contains('menu-item'));
                    if (hint) { hint.style.display = hasItems ? 'none' : 'block'; }
                });
            }

            function showToast(msg, type = 'info') {
                const el = document.createElement('div');
                el.className = `alert alert-${type} border-0 shadow-sm position-fixed bottom-0 end-0 m-3`;
                el.style.cssText = 'z-index:9999;max-width:320px';
                el.textContent = msg;
                document.body.appendChild(el);
                setTimeout(() => el.remove(), 3000);
            }
        });
    </script>
@endpush
