@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="mt-gutter-xl flex flex-col items-center gap-gutter-md sm:flex-row sm:justify-between">
        <p class="font-body text-body-sm text-light-on-surface-variant">
            Menampilkan
            <span class="font-label tabular-nums text-light-primary">{{ $paginator->firstItem() }}</span>–<span class="font-label tabular-nums text-light-primary">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-label tabular-nums text-light-primary">{{ $paginator->total() }}</span>
            {{ $unit ?? 'data' }}
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-base border border-light-outline-variant text-light-on-surface-variant opacity-50" aria-disabled="true">
                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-9 w-9 items-center justify-center rounded-base border border-light-outline-variant bg-light-surface-container-lowest text-light-primary transition-colors duration-state-change hover:bg-light-surface-container-low" aria-label="Halaman sebelumnya">
                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="flex h-9 min-w-9 items-center justify-center px-1 font-label text-label-md text-light-on-surface-variant">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="flex h-9 min-w-9 items-center justify-center rounded-base bg-light-primary px-2 font-label text-label-md tabular-nums text-light-on-primary">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="flex h-9 min-w-9 items-center justify-center rounded-base border border-light-outline-variant bg-light-surface-container-lowest px-2 font-label text-label-md tabular-nums text-light-primary transition-colors duration-state-change hover:bg-light-surface-container-low">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-9 w-9 items-center justify-center rounded-base border border-light-outline-variant bg-light-surface-container-lowest text-light-primary transition-colors duration-state-change hover:bg-light-surface-container-low" aria-label="Halaman berikutnya">
                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                </a>
            @else
                <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-base border border-light-outline-variant text-light-on-surface-variant opacity-50" aria-disabled="true">
                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                </span>
            @endif
        </div>
    </nav>
@endif
