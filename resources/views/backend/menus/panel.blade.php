{{-- One of the website's two menus: its links in the order visitors see them. --}}
<section class="menu-panel" aria-labelledby="menu-{{ $location->value }}-title">
    <div class="menu-panel-head">
        <div>
            <h3 id="menu-{{ $location->value }}-title">{{ $location->label() }}</h3>
            <p>{{ $hint }}</p>
        </div>
        <button type="button" class="btn btn-sm btn-gray-800" data-menu-add="{{ $location->value }}">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add link
        </button>
    </div>

    <ul class="menu-list" data-menu-list="{{ $location->value }}">
        @foreach ($links as $link)
            @include('backend.menus.row', ['link' => $link, 'depth' => 0])

            @foreach ($link->children as $child)
                @include('backend.menus.row', ['link' => $child, 'depth' => 1])
            @endforeach
        @endforeach
    </ul>
    <p class="menu-empty">No links here yet, so the website shows its standard ones. Add a link to choose your own.</p>

    <p class="menu-fixed"><i class="bi bi-lock" aria-hidden="true"></i>{{ $fixed }}</p>
</section>
