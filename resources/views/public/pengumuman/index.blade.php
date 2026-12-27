@extends('layouts.public')

@section('title', 'Pengumuman — Universitas Nusantara Jarak Jauh')

@section('content')
    <x-page-header
        eyebrow="Papan Informasi"
        title="Pengumuman Resmi"
        description="Jadwal akademik, pemberitahuan sistem, dan informasi penting lainnya bagi mahasiswa Universitas Nusantara Jarak Jauh."
    />

    <section class="py-gutter-xl md:py-section-lg bg-light-surface">
        <div class="max-w-5xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md lg:gap-gutter-lg">
                @foreach ($items as $item)
                    <a href="{{ route('pengumuman.detail', $item['slug']) }}" class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-xs hover:border-light-primary transition-colors duration-state-change">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            <span class="px-gutter-sm py-gutter-xs rounded-full {{ $item['badge'] === 'Penting' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-tertiary-container text-light-on-tertiary-container' }} font-body text-label-sm">{{ $item['badge'] }}</span>
                            <x-tanggal :value="$item['published_at']" short class="font-body text-body-sm text-light-on-surface-variant" />
                        </div>
                        <h2 class="font-title text-title-lg text-light-on-surface group-hover:text-light-primary pt-gutter-xs">{{ $item['title'] }}</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['excerpt'] }}</p>
                        <span class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary pt-gutter-sm">
                            <span>Baca Pengumuman</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </span>
                    </a>
                @endforeach
            </div>

            <x-pagination :paginator="$items" />
        </div>
    </section>
@endsection
