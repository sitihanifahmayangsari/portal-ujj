@props(['items' => []])

<nav aria-label="Jejak halaman" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
    @foreach ($items as $label => $url)
        @if ($loop->index > 0)
            <span aria-hidden="true">/</span>
        @endif
        @if ($url)
            <a href="{{ $url }}" class="hover:text-light-primary">{{ $label }}</a>
        @else
            <span class="text-light-on-surface">{{ $label }}</span>
        @endif
    @endforeach
</nav>
