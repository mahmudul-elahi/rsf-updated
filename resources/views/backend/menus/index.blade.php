@extends('backend.master')

@section('title', 'Menus')

@section('style')
    <style>
        .menu-builder {
            display: grid;
            gap: 1.5rem;
            align-items: start;
        }

        @media (min-width: 1200px) {
            .menu-builder {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* Stays on screen, because the link that was moved can be far down the page */
        .menu-status {
            position: fixed;
            bottom: 1.25rem;
            left: 50%;
            z-index: 1040;
            transform: translateX(-50%);
            pointer-events: none;
            color: var(--admin-muted);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .menu-status:not(:empty) {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            width: max-content;
            max-width: calc(100vw - 2rem);
            padding: 0.5rem 1rem;
            border-radius: 999px;
            background: var(--admin-surface);
            box-shadow: 0 1px 2px rgba(14, 42, 71, 0.12), 0 8px 28px rgba(14, 42, 71, 0.2);
        }

        .menu-status[data-state="saved"] {
            color: var(--admin-success);
        }

        .menu-status[data-state="error"] {
            color: var(--admin-danger);
        }

        .menu-panel {
            border-radius: var(--admin-radius-card);
            background: var(--admin-surface);
            box-shadow: 0 1px 2px rgba(14, 42, 71, 0.06), 0 6px 20px rgba(14, 42, 71, 0.05);
        }

        .menu-panel-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.125rem 1.25rem 1rem;
            border-bottom: 1px solid var(--admin-line-soft);
        }

        .menu-panel-head h3 {
            margin: 0;
            font-size: 1.0625rem;
            font-weight: 600;
        }

        .menu-panel-head p {
            max-width: 46ch;
            margin: 0.25rem 0 0;
            color: var(--admin-muted);
            font-size: 0.8125rem;
        }

        .menu-panel-head .btn {
            flex-shrink: 0;
        }

        .menu-list {
            --menu-indent: 2.25rem;
            margin: 0;
            padding: 0.5rem;
            list-style: none;
        }

        .menu-row {
            position: relative;
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto auto;
            align-items: center;
            gap: 0.5rem;
            min-height: 3.5rem;
            padding: 0.375rem 0.5rem 0.375rem 0.25rem;
            border-radius: var(--admin-radius-control);
            background: var(--admin-surface);
            transition: margin 0.15s ease, background-color 0.15s ease;
        }

        .menu-row:hover {
            background: #f5f8fb;
        }

        /* A sub-item is indented and tied to the link it opens from */
        .menu-row[data-depth="1"] {
            margin-left: var(--menu-indent);
        }

        .menu-row[data-depth="1"]::before {
            content: "";
            position: absolute;
            top: -0.375rem;
            bottom: 50%;
            left: -1.125rem;
            width: 0.875rem;
            border: solid #c4d3e2;
            border-width: 0 0 2px 2px;
            border-bottom-left-radius: 6px;
        }

        .menu-row[data-depth="1"] + .menu-row[data-depth="1"]::before {
            top: calc(-50% - 1px);
        }

        .menu-handle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.75rem;
            padding: 0;
            border: 0;
            border-radius: var(--admin-radius-chip);
            background: transparent;
            color: #8ea0b3;
            font-size: 1.25rem;
            cursor: grab;
            touch-action: none;
        }

        .menu-handle:hover {
            background: #e4ecf4;
            color: var(--admin-ink);
        }

        .menu-name {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            max-width: 100%;
            padding: 0;
            border: 0;
            background: transparent;
            color: var(--admin-ink);
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.35;
        }

        /* Cuts a long name at its end, which is on the left in Hebrew */
        .menu-name bdi {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .menu-name:hover {
            color: var(--admin-signal);
        }

        .menu-name:hover bdi {
            text-decoration: underline;
        }

        .menu-row[data-depth="1"] .menu-name {
            font-weight: 500;
        }

        .menu-target {
            display: block;
            overflow: hidden;
            color: var(--admin-muted);
            font-size: 0.8125rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .menu-target.is-broken {
            color: var(--admin-danger);
        }

        .menu-row .form-switch {
            min-height: 0;
            margin: 0;
        }

        .menu-row .form-check-input {
            margin-top: 0;
        }

        .menu-row.is-off .menu-name,
        .menu-row.is-parent-off .menu-name {
            color: #7b8a99;
            font-weight: 500;
        }

        .menu-row.is-off .menu-target,
        .menu-row.is-parent-off .menu-target {
            opacity: 0.8;
        }

        .menu-row.is-off .menu-name::after,
        .menu-row.is-parent-off:not(.is-off) .menu-name::after {
            content: "Hidden";
            flex-shrink: 0;
            padding: 0 0.4rem;
            border-radius: 4px;
            background: #e9eef3;
            color: var(--admin-muted);
            font-size: 0.75rem;
            font-weight: 500;
            line-height: 1.5;
        }

        .menu-row.is-parent-off:not(.is-off) .menu-name::after {
            content: "Hidden with the link above";
        }

        .menu-row .row-actions-menu {
            width: max-content;
            max-width: min(20rem, calc(100vw - 2rem));
        }

        .menu-row .dropdown-item {
            white-space: normal;
        }

        /* The admin theme makes every span in a dropdown 30px wide */
        .menu-row .dropdown-item span {
            width: auto;
        }

        .menu-row .dropdown-item[hidden] {
            display: none;
        }

        /* Where the dragged link will land */
        .menu-row.menu-ghost {
            background: #e8f1fb;
            box-shadow: inset 0 0 0 2px var(--admin-signal);
        }

        .menu-row.menu-ghost > * {
            opacity: 0.45;
        }

        .menu-row.menu-drag {
            margin-left: 0;
            box-shadow: 0 12px 32px rgba(14, 42, 71, 0.24);
            opacity: 0.97 !important;
        }

        .menu-row.menu-drag::before {
            display: none;
        }

        .menu-list.is-dragging,
        .menu-list.is-dragging * {
            cursor: grabbing;
        }

        .menu-row.is-moved {
            animation: menu-moved 1.2s ease;
        }

        @keyframes menu-moved {
            from {
                background: #d5e7fa;
            }
        }

        .menu-fixed,
        .menu-empty {
            margin: 0;
            color: var(--admin-muted);
            font-size: 0.8125rem;
        }

        .menu-fixed {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            border-top: 1px solid var(--admin-line-soft);
        }

        .menu-empty {
            padding: 2rem 1.25rem;
            text-align: center;
        }

        .menu-list:has(.menu-row) + .menu-empty,
        .menu-list:not(:has(.menu-row)) {
            display: none;
        }

        .menu-dialog .modal-content {
            border: 0;
            border-radius: var(--admin-radius-card);
        }

        .menu-dialog .modal-header,
        .menu-dialog .modal-footer {
            border-color: var(--admin-line-soft);
        }

        /* The arrow sits on the right, so a Hebrew choice keeps clear of it */
        .menu-dialog .form-select {
            text-align: left;
        }

        @media (max-width: 575.98px) {
            .menu-list {
                --menu-indent: 1.5rem;
                padding: 0.25rem;
            }

            .menu-row[data-depth="1"]::before {
                left: -0.75rem;
                width: 0.625rem;
            }

            .menu-panel-head {
                padding-inline: 1rem;
            }

            .menu-row.is-parent-off:not(.is-off) .menu-name::after {
                content: "Hidden";
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .menu-row {
                transition: none;
            }

            .menu-row.is-moved {
                animation: none;
            }
        }
    </style>
@endsection

@section('content')
    <div class="d-flex justify-content-between flex-wrap align-items-end gap-2 py-4">
        <div>
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" aria-label="Dashboard"><i class="bi bi-house-door"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Menus</li>
                </ol>
            </nav>
            <h2 class="h4 mb-1">Menus</h2>
            <p class="mb-0 text-muted">Each list shows the links in the same order as the website. Changes are saved straight away.</p>
        </div>
        <span class="menu-status" data-menu-status role="status" aria-live="polite"></span>
    </div>

    <div class="menu-builder" data-menu-builder data-reorder-url="{{ route('menus.reorder') }}" data-csrf="{{ csrf_token() }}">
        @include('backend.menus.panel', [
            'location' => \App\Enums\MenuLocation::HEADER,
            'links' => $topMenu,
            'hint' => 'The first link is on the right of the bar. Drag a link up or down to reorder it, or to the right to put it under the one above.',
            'fixed' => 'The “צור קשר” button always comes last.',
        ])

        @include('backend.menus.panel', [
            'location' => \App\Enums\MenuLocation::FOOTER,
            'links' => $footer,
            'hint' => 'The links under “מפת אתר” at the bottom of every page. Drag a link up or down to reorder it.',
            'fixed' => 'The “הגדרות עוגיות” link always comes last.',
        ])
    </div>

    @include('backend.menus.dialog')
@endsection

@push('scripts')
    <script src="{{ asset('backend/vendor/sortablejs/Sortable.min.js') }}"></script>
    <script src="{{ asset('backend/js/menu-builder.js').'?v='.filemtime(public_path('backend/js/menu-builder.js')) }}"></script>
@endpush
