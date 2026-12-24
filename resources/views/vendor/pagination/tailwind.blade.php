{{-- Paginasi berbahasa Indonesia dengan warna situs. Laravel memakai berkas ini otomatis untuk links(). --}}
@if ($paginator->hasPages())
    @php($item = 'inline-flex h-11 min-w-11 items-center justify-center rounded-lg border px-3 text-sm font-semibold')
    <nav aria-label="Paginasi" class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
        </p>
        <div class="flex flex-wrap items-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="{{ $item }} border-brand/15 bg-surface text-muted" aria-disabled="true">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $item }} border-brand/25 bg-white text-brand hover:bg-brand-soft">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-1 text-muted">{{ $element }}</span>
                @else
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span aria-current="page" class="{{ $item }} border-brand bg-brand text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="{{ $item }} border-brand/25 bg-white text-brand hover:bg-brand-soft">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $item }} border-brand/25 bg-white text-brand hover:bg-brand-soft">Berikutnya</a>
            @else
                <span class="{{ $item }} border-brand/15 bg-surface text-muted" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>
@endif
