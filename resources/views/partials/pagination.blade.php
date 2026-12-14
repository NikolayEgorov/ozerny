@if($paginator->hasPages())
    <div class="table-footer-control">
        <span class="table-pagination-info">@lang('З') {{ (($paginator->currentPage() - 1) * $paginator->perPage()) + 1 }} @lang('до') {{ $paginator->currentPage() * $paginator->perPage() }} @lang('із') {{ $paginator->total() }} @lang('записів')</span>
        <nav aria-label="Page navigation">
            <ul class="pagination mb-0 gap-1">
                <li class="page-item{{ $paginator->onFirstPage() ? ' disabled' : '' }}">
                    <a class="page-link border-0" href="{{ $paginator->onFirstPage() ? 'javascript:void(0)' : $paginator->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a>
                </li>

                @foreach($paginator->linkCollection() as $index => $link)
                    @if(! $index || $index === count($paginator->linkCollection()) - 1) @continue @endif

                    <li class="page-item{{ ($paginator->currentPage() === $link['page']) ? ' active' : '' }}">
                        <a class="page-link border-0" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                    </li>
                @endforeach

                <li class="page-item{{ $paginator->onLastPage() ? ' disabled' : '' }}">
                    <a class="page-link border-0" href="{{ $paginator->onLastPage() ? 'javascript:void(0)' : $paginator->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a>
                </li>
            </ul>
        </nav>
    </div>
@endif
