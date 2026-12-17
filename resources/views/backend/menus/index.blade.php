@extends('backend.master')

@section('title', 'Menu builder')

@section('style')
    <style>
        .menu-layout {
            display: grid;
            gap: 1.5rem;
            align-items: start;
        }

        @media (min-width: 1200px) {
            .menu-layout {
                grid-template-columns: minmax(0, 1fr) 360px;
            }

            .menu-add {
                position: sticky;
                top: 1.5rem;
            }
        }

        .menu-card {
            border: 0;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 1px 2px rgba(14, 42, 71, 0.06), 0 6px 20px rgba(14, 42, 71, 0.05);
        }

        .menu-card-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem 1rem;
            padding: 1.125rem 1.25rem;
            border-bottom: 1px solid #e8eef4;
        }

        .menu-card-head h3 {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
        }

        .menu-card-head p {
            margin: 0.125rem 0 0;
            color: #64748b;
            font-size: 0.8125rem;
        }

        .menu-status {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            color: #64748b;
            font-size: 0.8125rem;
            transition: opacity 0.3s ease;
        }

        .menu-status[data-state="idle"] {
            opacity: 0;
        }

        .menu-status[data-state="saved"] {
            color: #0f7a4f;
        }

        .menu-status[data-state="error"] {
            color: #c81e3a;
        }

        .menu-tree,
        .menu-children {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .menu-tree {
            padding: 0.5rem;
        }

        .menu-row-main {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto auto;
            align-items: center;
            gap: 0.25rem 0.75rem;
            padding: 0.625rem 0.5rem 0.625rem 0.25rem;
            border-radius: 0.75rem;
            transition: background-color 0.2s ease;
        }

        .menu-row-main:hover {
            background: #f5f8fb;
        }

        .menu-tree > .menu-row + .menu-row {
            border-top: 1px solid #eef2f6;
        }

        .menu-handle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 40px;
            padding: 0;
            border: 0;
            border-radius: 0.5rem;
            background: transparent;
            color: #9aabbd;
            font-size: 1.125rem;
            cursor: grab;
            touch-action: none;
        }

        .menu-handle:hover,
        .menu-handle:focus-visible {
            background: #e8eff6;
            color: var(--admin-ink, #0e2a47);
        }

        .menu-row-text {
            min-width: 0;
        }

        .menu-row-name {
            display: block;
            text-align: left;
            overflow: hidden;
            color: var(--admin-ink, #0e2a47);
            font-weight: 600;
            text-decoration: none;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .menu-row-name:hover {
            color: var(--admin-signal, #205fa4);
        }

        .menu-children .menu-row-name {
            font-weight: 500;
        }

        .menu-row-link {
            display: flex;
            gap: 0.5rem;
            min-width: 0;
            color: #64748b;
            font-size: 0.78rem;
        }

        .menu-row-type {
            flex-shrink: 0;
        }

        .menu-row-url {
            overflow: hidden;
            color: #94a3b8;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .menu-row-flags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.375rem;
        }

        .menu-flag {
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .menu-flag.is-top {
            background: #e5effa;
            color: #164778;
        }

        .menu-flag.is-footer {
            background: #e3f4ec;
            color: #0f6b45;
        }

        .menu-flag.is-off {
            background: #eef1f4;
            color: #64748b;
        }

        .menu-row.is-off > .menu-row-main .menu-row-name {
            color: #8a99a8;
        }

        .menu-children {
            margin: 0 0 0.375rem 1.75rem;
            padding-left: 0.75rem;
            border-left: 2px solid #e3ebf3;
        }

        /* An empty sub-item list stays a thin line so nothing shifts when a drag starts. */
        .menu-children:not(:has(> .menu-row)) {
            height: 6px;
            margin: -4px 0 0 2.5rem;
            padding: 0;
            border: 0;
            border-radius: 3px;
        }

        .menu-tree.is-dragging:not(.is-dragging-parent) .menu-children:not(:has(> .menu-row)) {
            background: repeating-linear-gradient(90deg, #9fb9d4 0 6px, transparent 6px 11px) center / 100% 2px no-repeat;
        }

        .menu-ghost > .menu-row-main {
            background: #e8f1fb;
            box-shadow: inset 0 0 0 1.5px var(--admin-signal, #205fa4);
        }

        .menu-ghost > .menu-row-main > * {
            opacity: 0.35;
        }

        .menu-drag {
            border-radius: 0.75rem;
            background: #fff;
            box-shadow: 0 12px 32px rgba(14, 42, 71, 0.22);
            opacity: 0.96 !important;
        }

        .menu-drag .menu-children {
            display: none;
        }

        .menu-row.is-moved > .menu-row-main {
            animation: menu-moved 1.2s ease;
        }

        @keyframes menu-moved {
            from {
                background: #dcebfa;
            }
        }

        /* Only offer the moves that make sense for where the item is. */
        .menu-row:first-child > .menu-row-main [data-menu-move="up"],
        .menu-row:last-child > .menu-row-main [data-menu-move="down"],
        .menu-tree > .menu-row:first-child > .menu-row-main [data-menu-move="nest"],
        .menu-row:has(> .menu-children > .menu-row) > .menu-row-main [data-menu-move="nest"],
        .menu-children [data-menu-move="nest"],
        .menu-tree > .menu-row > .menu-row-main [data-menu-move="unnest"] {
            display: none;
        }

        .menu-empty {
            padding: 2.5rem 1.5rem;
            color: #64748b;
            text-align: center;
        }

        .menu-empty .bi {
            display: block;
            margin-bottom: 0.5rem;
            color: #9aabbd;
            font-size: 2rem;
        }

        .menu-add .menu-card-body {
            padding: 1.25rem;
        }

        @media (max-width: 575.98px) {
            .menu-tree {
                padding: 0.25rem;
            }

            .menu-row-main {
                grid-template-columns: auto minmax(0, 1fr) auto;
                grid-template-areas:
                    "handle text actions"
                    ". flags flags";
                padding-right: 0.25rem;
            }

            .menu-handle {
                grid-area: handle;
            }

            .menu-row-text {
                grid-area: text;
            }

            .menu-row-flags {
                grid-area: flags;
                padding-bottom: 0.125rem;
            }

            .menu-row-main .row-actions {
                grid-area: actions;
            }

            .menu-children {
                margin-left: 1rem;
                padding-left: 0.5rem;
            }

            .menu-row-url {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .menu-row.is-moved > .menu-row-main {
                animation: none;
            }
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap align-items-center gap-3 py-4">
        <div>
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" aria-label="Dashboard"><i class="bi bi-house-door"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Menu builder</li>
                </ol>
            </nav>
            <h2 class="h4 mb-1">Menu builder</h2>
            <p class="mb-0 text-muted small">Choose the links in the website’s top menu and footer.</p>
        </div>
        <a href="#add-menu-item" class="btn btn-sm btn-gray-800 d-inline-flex align-items-center d-xl-none">
            <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Add item
        </a>
    </div>

    <div class="menu-layout">
        <section class="menu-card" aria-labelledby="menu-tree-title">
            <div class="menu-card-head">
                <div>
                    <h3 id="menu-tree-title">Website menu</h3>
                    <p>Drag <i class="bi bi-grip-vertical" aria-hidden="true"></i> to reorder. Drop an item on the dotted line under another to make it a sub-item.</p>
                </div>
                <span class="menu-status" data-menu-status data-state="idle" role="status" aria-live="polite"></span>
            </div>

            @if ($menus->isEmpty())
                <div class="menu-empty">
                    <i class="bi bi-list-nested" aria-hidden="true"></i>
                    No menu items yet. Add the first one with the form.
                </div>
            @endif

            <ul class="menu-tree" data-menu-tree data-reorder-url="{{ route('menus.reorder') }}">@foreach ($menus as $menu)@include('backend.menus.menu-item', ['menu' => $menu, 'depth' => 0])@endforeach</ul>
        </section>

        <section class="menu-card menu-add" id="add-menu-item" aria-labelledby="menu-add-title">
            <div class="menu-card-head">
                <div>
                    <h3 id="menu-add-title">Add a menu item</h3>
                    <p>It goes at the end. Drag it into place after.</p>
                </div>
            </div>
            <div class="menu-card-body">
                <form action="{{ route('menus.store') }}" method="POST">
                    @csrf
                    @include('backend.menus.form', ['menu' => null])
                    <button type="submit" class="btn btn-gray-800 w-100">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add to menu
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
    <script>
        (function () {
            var tree = document.querySelector('[data-menu-tree]');
            var status = document.querySelector('[data-menu-status]');
            var notyf = window.Notyf ? new Notyf({ duration: 6000, dismissible: true, position: { x: 'right', y: 'bottom' } }) : null;
            var queue = Promise.resolve();
            var statusTimer;

            if (!tree || !window.Sortable) {
                return;
            }

            function rowsIn(list) {
                return Array.prototype.filter.call(list.children, function (element) {
                    return element.classList.contains('menu-row');
                });
            }

            function childList(row) {
                return row.querySelector(':scope > .menu-children');
            }

            function hasChildren(row) {
                var list = childList(row);

                return !!list && rowsIn(list).length > 0;
            }

            function makeSortable(list) {
                Sortable.create(list, {
                    group: 'menu',
                    handle: '.menu-handle',
                    draggable: '.menu-row',
                    animation: 180,
                    easing: 'cubic-bezier(.2, .8, .2, 1)',
                    forceFallback: true,
                    fallbackOnBody: true,
                    swapThreshold: 0.65,
                    invertSwap: true,
                    emptyInsertThreshold: 8,
                    ghostClass: 'menu-ghost',
                    dragClass: 'menu-drag',
                    onStart: function (event) {
                        tree.classList.add('is-dragging');
                        tree.classList.toggle('is-dragging-parent', hasChildren(event.item));
                    },
                    onMove: function (event) {
                        return event.to === tree || !hasChildren(event.dragged);
                    },
                    onEnd: function (event) {
                        tree.classList.remove('is-dragging', 'is-dragging-parent');

                        if (event.from !== event.to || event.oldIndex !== event.newIndex) {
                            settle(event.item);
                        }
                    },
                });
            }

            /** Top-level items keep a list for sub-items; sub-items never hold one. */
            function normalize() {
                rowsIn(tree).forEach(function (row) {
                    if (!childList(row)) {
                        var list = document.createElement('ul');
                        list.className = 'menu-children';
                        row.appendChild(list);
                        makeSortable(list);
                    }
                });

                tree.querySelectorAll('.menu-children .menu-row > .menu-children').forEach(function (list) {
                    list.remove();
                });
            }

            function settle(row) {
                normalize();
                row.classList.remove('is-moved');
                void row.offsetWidth;
                row.classList.add('is-moved');
                save();
            }

            function setStatus(state, text) {
                clearTimeout(statusTimer);
                status.dataset.state = state;
                status.innerHTML = text;

                if (state === 'saved') {
                    statusTimer = setTimeout(function () { status.dataset.state = 'idle'; }, 2500);
                }
            }

            function serialize() {
                var items = [];

                rowsIn(tree).forEach(function (row, index) {
                    items.push({ id: Number(row.dataset.id), parent_id: null, order: index + 1 });

                    rowsIn(childList(row)).forEach(function (child, childIndex) {
                        items.push({ id: Number(child.dataset.id), parent_id: Number(row.dataset.id), order: childIndex + 1 });
                    });
                });

                return items;
            }

            function save() {
                var items = serialize();
                setStatus('saving', '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Saving…');

                queue = queue.then(function () {
                    return fetch(tree.dataset.reorderUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': @json(csrf_token()),
                        },
                        body: JSON.stringify({ items: items }),
                    }).then(function (response) {
                        return response.json().catch(function () { return {}; }).then(function (body) {
                            if (!response.ok) {
                                throw new Error(body.message || 'The new order could not be saved.');
                            }

                            setStatus('saved', '<i class="bi bi-check2-circle" aria-hidden="true"></i> Saved');
                        });
                    }).catch(function (error) {
                        setStatus('error', '<i class="bi bi-exclamation-circle" aria-hidden="true"></i> Not saved');

                        if (notyf) {
                            notyf.error(error.message + ' The page will reload with the last saved order.');
                        }

                        setTimeout(function () { window.location.reload(); }, 2500);
                    });
                });
            }

            function move(row, direction) {
                var previous = row.previousElementSibling;
                var next = row.nextElementSibling;

                if (direction === 'up' && previous) {
                    previous.before(row);
                } else if (direction === 'down' && next) {
                    next.after(row);
                } else if (direction === 'nest' && previous && !hasChildren(row)) {
                    childList(previous).appendChild(row);
                } else if (direction === 'unnest') {
                    row.parentElement.closest('.menu-row').after(row);
                } else {
                    return;
                }

                settle(row);
                row.querySelector('.row-actions-toggle').focus();
            }

            tree.addEventListener('click', function (event) {
                var button = event.target.closest('[data-menu-move]');

                if (button) {
                    move(button.closest('.menu-row'), button.dataset.menuMove);
                }
            });

            [tree].concat(Array.prototype.slice.call(tree.querySelectorAll('.menu-children'))).forEach(makeSortable);
        })();
    </script>
@endpush
