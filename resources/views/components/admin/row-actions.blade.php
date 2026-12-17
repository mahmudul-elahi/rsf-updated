{{-- The "more" menu at the end of every list row in the admin: the same button and menu on every page. --}}
@props([
    'view' => null,
    'viewLabel' => 'View',
    'viewExternal' => false,
    'edit' => null,
    'delete' => null,
    'confirm' => 'Delete this item?',
])

<div {{ $attributes->merge(['class' => 'dropdown row-actions']) }}>
    <button type="button" class="row-actions-toggle" data-bs-toggle="dropdown" aria-expanded="false"
        aria-label="Actions">
        <i class="bi bi-three-dots" aria-hidden="true"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-end row-actions-menu">
        @if ($view)
            <a class="dropdown-item" href="{{ $view }}" @if ($viewExternal) target="_blank" rel="noopener" @endif>
                <i class="bi {{ $viewExternal ? 'bi-box-arrow-up-right' : 'bi-eye' }}" aria-hidden="true"></i>
                {{ $viewLabel }}
            </a>
        @endif

        {{ $slot }}

        @if ($edit)
            <a class="dropdown-item" href="{{ $edit }}">
                <i class="bi bi-pencil" aria-hidden="true"></i> Edit
            </a>
        @endif

        @if ($delete)
            <div class="dropdown-divider" role="separator"></div>
            <form action="{{ $delete }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="dropdown-item row-actions-danger" data-confirm="{{ $confirm }}">
                    <i class="bi bi-trash3" aria-hidden="true"></i> Delete
                </button>
            </form>
        @endif
    </div>
</div>
