@if ($paginator->hasPages())
    <nav class="pager" aria-label="Halaman">
        @if ($paginator->onFirstPage())<span class="off">‹</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹</a>@endif
        @foreach ($elements as $element)
            @if (is_string($element))<span>{{ $element }}</span>@endif
            @if (is_array($element))
                @foreach ($element as $nomor => $url)
                    @if ($nomor == $paginator->currentPage())<span class="on">{{ $nomor }}</span>@else<a href="{{ $url }}">{{ $nomor }}</a>@endif
                @endforeach
            @endif
        @endforeach
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">›</a>@else<span class="off">›</span>@endif
    </nav>
@endif
