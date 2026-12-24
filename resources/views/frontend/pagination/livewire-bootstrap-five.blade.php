@if ($paginator->hasPages())
    {{-- The first page has one address, without ?page=1 --}}
    @php($address = fn (?string $url): string => (string) preg_replace('/[?&]page=1$/', '', (string) $url))
    <nav aria-label="ניווט בין עמודים">
        <ul class="pagination">
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">&lsaquo;</span></li>
            @else
                <li class="page-item"><a href="{{ $address($paginator->previousPageUrl()) }}" class="page-link" wire:click.prevent="previousPage" x-on:click="$el.closest('section').scrollIntoView()" rel="prev" aria-label="הקודם">&lsaquo;</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true" wire:key="pagination-gap-{{ $loop->index }}"><span class="page-link">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page" wire:key="pagination-page-{{ $page }}"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item" wire:key="pagination-page-{{ $page }}"><a href="{{ $address($url) }}" class="page-link" wire:click.prevent="gotoPage({{ $page }})" x-on:click="$el.closest('section').scrollIntoView()">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="page-item"><a href="{{ $paginator->nextPageUrl() }}" class="page-link" wire:click.prevent="nextPage" x-on:click="$el.closest('section').scrollIntoView()" rel="next" aria-label="הבא">&rsaquo;</a></li>
            @else
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">&rsaquo;</span></li>
            @endif
        </ul>
    </nav>
@endif
