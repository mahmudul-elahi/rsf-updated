@if ($paginator->hasPages())
    <nav aria-label="ניווט בין עמודים">
        <ul class="pagination">
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">&lsaquo;</span></li>
            @else
                <li class="page-item"><button type="button" class="page-link" wire:click="previousPage" wire:loading.attr="disabled" rel="prev" aria-label="הקודם">&lsaquo;</button></li>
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
                            <li class="page-item" wire:key="pagination-page-{{ $page }}"><button type="button" class="page-link" wire:click="gotoPage({{ $page }})" wire:loading.attr="disabled">{{ $page }}</button></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="page-item"><button type="button" class="page-link" wire:click="nextPage" wire:loading.attr="disabled" rel="next" aria-label="הבא">&rsaquo;</button></li>
            @else
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">&rsaquo;</span></li>
            @endif
        </ul>
    </nav>
@endif
