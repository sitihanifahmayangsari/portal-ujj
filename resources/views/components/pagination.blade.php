@props(['paginator'])

@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        if ($last <= 5) {
            $start = 1;
            $end = $last;
        } else {
            $start = max(1, $current - 1);
            $end = min($last, $current + 1);
            if ($start === 1) {
                $end = min($last, 3);
            }
            if ($end === $last) {
                $start = max(1, $last - 2);
            }
        }
        $urls = $paginator->getUrlRange($start, $end);
    @endphp

    <nav aria-label="Paginasi halaman" class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center gap-gutter-xs px-gutter-sm md:px-gutter-md py-gutter-xs md:py-gutter-sm rounded bg-light-surface-container-low text-light-on-surface-variant font-body text-label-md md:text-label-lg" aria-disabled="true">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                <span>Sebelumnya</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-gutter-xs px-gutter-sm md:px-gutter-md py-gutter-xs md:py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant font-body text-label-md md:text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                <span>Sebelumnya</span>
            </a>
        @endif

        <div class="flex items-center gap-gutter-xs">
            @if ($start > 1)
                <span class="w-9 h-9 md:w-10 md:h-10 inline-flex items-center justify-center font-body text-label-md text-light-on-surface-variant">…</span>
            @endif

            @foreach ($urls as $page => $url)
                @if ($page == $current)
                    <span aria-current="page" class="w-9 h-9 md:w-10 md:h-10 inline-flex items-center justify-center rounded bg-light-primary text-light-on-primary font-body text-label-md md:text-label-lg tabular-nums">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="w-9 h-9 md:w-10 md:h-10 inline-flex items-center justify-center rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-label-md md:text-label-lg tabular-nums hover:bg-light-surface-container-low transition-colors duration-state-change">{{ $page }}</a>
                @endif
            @endforeach

            @if ($end < $last)
                <span class="w-9 h-9 md:w-10 md:h-10 inline-flex items-center justify-center font-body text-label-md text-light-on-surface-variant">…</span>
            @endif
        </div>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-gutter-xs px-gutter-sm md:px-gutter-md py-gutter-xs md:py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-body text-label-md md:text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                <span>Berikutnya</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
            </a>
        @else
            <span class="inline-flex items-center gap-gutter-xs px-gutter-sm md:px-gutter-md py-gutter-xs md:py-gutter-sm rounded bg-light-surface-container-low text-light-on-surface-variant font-body text-label-md md:text-label-lg" aria-disabled="true">
                <span>Berikutnya</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
            </span>
        @endif
    </nav>
@endif
