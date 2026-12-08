{{-- Tombol halaman (1 2 3 ...). Dipanggil dari index pakai links('pagination.catalogue') --}}

@if ($paginator->hasPages())
    <nav class="it-pagination" role="navigation" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="it-page-btn is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">&lsaquo;</span>
        @else
            <a class="it-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">&lsaquo;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="it-page-btn is-disabled">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="it-page-btn is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="it-page-btn" href="{{ $url }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="it-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">&rsaquo;</a>
        @else
            <span class="it-page-btn is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">&rsaquo;</span>
        @endif
    </nav>
@endif