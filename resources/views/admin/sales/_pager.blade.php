@if($p->hasPages())
    <nav class="pager" aria-label="التنقل بين الصفحات">
        @if($p->onFirstPage())
            <span class="off">السابق</span>
        @else
            <a href="{{ $p->previousPageUrl() }}">السابق</a>
        @endif

        @php($start = max(1, $p->currentPage() - 2))
        @php($end = min($p->lastPage(), $p->currentPage() + 2))
        @for($i = $start; $i <= $end; $i++)
            @if($i === $p->currentPage())
                <span class="on">{{ $i }}</span>
            @else
                <a href="{{ $p->url($i) }}">{{ $i }}</a>
            @endif
        @endfor

        @if($p->hasMorePages())
            <a href="{{ $p->nextPageUrl() }}">التالي</a>
        @else
            <span class="off">التالي</span>
        @endif
    </nav>
@endif
