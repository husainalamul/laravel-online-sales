@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Halaman katalog">
        {{-- Tombol Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true">← Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">← Sebelumnya</a>
        @endif

        {{-- Info Halaman Saat Ini --}}
        <span class="active">
            {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
        </span>

        {{-- Tombol Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya →</a>
        @else
            <span aria-disabled="true">Berikutnya →</span>
        @endif
    </nav>
@endif
