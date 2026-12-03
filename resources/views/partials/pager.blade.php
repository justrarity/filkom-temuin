@if($items->hasPages())
    @php
        $current = $items->currentPage();
        $last = $items->lastPage();
        $pages = collect([1, $last]);
        for ($i = $current - 1; $i <= $current + 1; $i++) {
            if ($i > 1 && $i < $last) { $pages->push($i); }
        }
        $pages = $pages->unique()->sort()->values();
    @endphp
    <div class="pager">
        @if($items->onFirstPage())
            <span class="disabled">&lt;</span>
        @else
            <a href="{{ $items->previousPageUrl() }}">&lt;</a>
        @endif

        @foreach($pages as $idx => $p)
            @if($idx > 0 && $p - $pages[$idx - 1] > 1)
                <span class="dots">...</span>
            @endif
            @if($p == $current)
                <span class="active">{{ $p }}</span>
            @else
                <a href="{{ $items->url($p) }}">{{ $p }}</a>
            @endif
        @endforeach

        @if($items->hasMorePages())
            <a href="{{ $items->nextPageUrl() }}">&gt;</a>
        @else
            <span class="disabled">&gt;</span>
        @endif
    </div>
@endif