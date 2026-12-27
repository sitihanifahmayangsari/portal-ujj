@props(['item', 'compact' => false])

<a href="{{ route('berita.detail', $item['slug']) }}" class="group h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change">
    <div class="h-44 md:h-48 bg-light-primary-container overflow-hidden">
        <img src="{{ asset($item['image_path']) }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover" loading="lazy">
    </div>
    <div class="p-gutter-md md:p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="px-gutter-sm py-gutter-xs rounded-full {{ $item['category'] === 'Akademik' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-tertiary-container text-light-on-tertiary-container' }} font-body text-label-sm">{{ $item['category'] }}</span>
                <x-tanggal :value="$item['published_at']" short class="font-body text-body-sm text-light-on-surface-variant" />
            </div>
            <h3 class="font-title text-title-md md:text-title-lg text-light-on-surface group-hover:text-light-primary pt-gutter-xs">
                {{ $item['title'] }}
            </h3>
            @unless ($compact)
                <p class="font-body text-body-sm md:text-body-md text-light-on-surface-variant">{{ $item['excerpt'] }}</p>
            @endunless
        </div>
        <span class="inline-flex items-center gap-gutter-xs font-body text-label-md md:text-label-lg text-light-primary">
            <span>Baca Berita</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </span>
    </div>
</a>
