@extends('layouts.public')

@section('title', 'Fasilitas — Universitas Nusantara Jarak Jauh')

@section('content')
    <x-page-header
        eyebrow="Ekosistem Belajar"
        title="Fasilitas Pembelajaran Digital"
        description="Infrastruktur belajar modern yang dapat diakses seluruh mahasiswa tanpa biaya tambahan, dari mana saja di Indonesia."
    />

    <section class="py-gutter-xl md:py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                @foreach ($items as $item)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl overflow-hidden flex flex-col">
                        <div class="h-48 md:h-56 bg-light-primary-container overflow-hidden">
                            <img src="{{ asset($item['image_path']) }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        <div class="p-gutter-lg flex flex-col gap-gutter-md flex-1">
                            <header class="flex items-center gap-gutter-md">
                                <span class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-light-primary text-light-on-primary shrink-0">
                                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $item['icon'] }}</span>
                                </span>
                                <h2 class="font-title text-title-lg text-light-on-surface">{{ $item['name'] }}</h2>
                            </header>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['long_description'] }}</p>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                                @foreach ($item['features'] as $feature)
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-light-primary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-pagination :paginator="$items" />
        </div>
    </section>
@endsection
