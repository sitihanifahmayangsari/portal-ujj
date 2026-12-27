@extends('layouts.public')

@section('title', 'Beranda — Universitas Nusantara Jarak Jauh')

@section('content')
    <section class="bg-light-primary text-light-on-primary py-gutter-xl md:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6 lg:col-start-1 lg:row-start-1 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <span class="inline-flex w-fit items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-accent font-body text-label-sm md:text-label-md">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified</span>
                    <span>{{ $site['hero_badge'] }}</span>
                </span>
                <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                    {{ $site['hero_title'] }}
                </h1>
                <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                    {{ $site['hero_subtitle'] }}
                </p>
                <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-gutter-sm md:gap-gutter-md pt-gutter-xs">
                    <a href="{{ route('program-studi') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-accent text-on-accent font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                        <span>Lihat Program Studi</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('bantuan') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-light-primary-container text-light-on-primary border border-light-on-primary-container font-body text-label-lg hover:bg-light-tertiary transition-colors duration-state-change">
                        <span>Kunjungi Pusat Bantuan</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 lg:col-start-7 lg:row-start-1 lg:row-span-2 order-2 lg:order-none">
                <div class="rounded-lg lg:rounded-xl overflow-hidden border border-light-primary-container bg-light-primary-container shadow-lg">
                    <img src="{{ asset($site['hero_image_path']) }}" alt="Mahasiswa Universitas Nusantara Jarak Jauh belajar bersama dengan laptop" class="w-full h-48 md:h-[420px] object-cover">
                </div>
            </div>

            <div class="lg:col-span-6 lg:col-start-1 lg:row-start-2 order-3 lg:order-none grid grid-cols-3 gap-gutter-sm md:gap-gutter-lg pt-gutter-md border-t border-light-primary-container">
                @foreach ($site['stats'] as $stat)
                    <div>
                        <p class="font-headline text-title-lg md:text-headline-sm text-accent tabular-nums">{{ $stat['value'] }}</p>
                        <p class="font-body text-label-sm md:text-body-sm text-light-on-primary-container">
                            <span class="md:hidden">{{ $stat['mobile_label'] }}</span>
                            <span class="hidden md:inline">{{ $stat['label'] }}</span>
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-gutter-xl md:py-section-lg bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-md lg:gap-gutter-xl">
            <span class="lg:hidden font-body text-label-md text-light-secondary">Sambutan Rektor</span>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-center">
                <div class="lg:col-span-4">
                    <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                        <img src="{{ asset($site['rector_image_path']) }}" alt="{{ $site['rector_name'] }}, Rektor Universitas Nusantara Jarak Jauh" class="w-full h-64 lg:h-[380px] object-cover object-top">
                    </div>
                </div>
                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <span class="hidden lg:inline font-body text-label-lg text-light-secondary">Sambutan Rektor</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                        {{ $site['welcome_title'] }}
                    </h2>
                    <p class="font-body text-body-md md:text-body-lg text-light-on-surface text-pretty">
                        {{ $site['welcome_text'] }}
                    </p>
                    <p class="hidden md:block font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">
                        {{ $site['welcome_subtext'] }}
                    </p>
                    <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                        <div>
                            <p class="font-title text-title-md md:text-title-lg text-light-on-surface">{{ $site['rector_name'] }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $site['rector_title'] }}</p>
                        </div>
                        <span class="hidden sm:inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-tertiary-container text-light-on-tertiary-container font-body text-label-md">
                            {{ $site['rector_period'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="berita" class="py-gutter-xl md:py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg md:gap-gutter-xl">
            <div class="flex items-end justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-md md:text-label-lg text-light-secondary">Kabar Kampus</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Berita Terbaru</h2>
                </div>
                <a href="{{ route('berita') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-md md:text-label-lg text-light-primary hover:underline">
                    <span class="hidden sm:inline">Lihat Semua Berita</span>
                    <span class="sm:hidden">Semua</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($berita as $item)
                    <x-news-card :item="$item" />
                @endforeach
            </div>
        </div>
    </section>

    <section id="program-studi" class="py-gutter-xl md:py-section-lg bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-md md:text-label-lg text-light-secondary">Papan Informasi</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-primary">Pengumuman Resmi</h2>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    @foreach ($pengumuman as $item)
                        <a href="{{ route('pengumuman.detail', $item['slug']) }}" class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-xs hover:border-light-primary transition-colors duration-state-change">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="px-gutter-sm py-gutter-xs rounded-full {{ $item['badge'] === 'Penting' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-tertiary-container text-light-on-tertiary-container' }} font-body text-label-sm">{{ $item['badge'] }}</span>
                                <x-tanggal :value="$item['published_at']" short class="font-body text-body-sm text-light-on-surface-variant" />
                            </div>
                            <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-primary">{{ $item['title'] }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item['excerpt'] }}</p>
                        </a>
                    @endforeach
                </div>

                <a href="{{ route('pengumuman') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-md md:text-label-lg text-light-primary hover:underline">
                    <span>Lihat Semua Pengumuman</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-md md:text-label-lg text-light-secondary">Pilihan Karier &amp; Keilmuan</span>
                        <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-primary">Program Studi Unggulan</h2>
                    </div>
                    <a href="{{ route('program-studi') }}" class="font-body text-label-md md:text-label-lg text-light-primary hover:underline">Lihat Semua</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm md:gap-gutter-md items-stretch">
                    @foreach ($programStudi as $prodi)
                        <a href="{{ route('program-studi.detail', $prodi['slug']) }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md md:p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change">
                            <div class="flex flex-col gap-gutter-sm">
                                <header class="flex items-center gap-gutter-sm md:gap-gutter-md">
                                    <span class="inline-flex items-center justify-center w-10 h-10 md:w-11 md:h-11 rounded-md bg-light-primary text-light-on-primary shrink-0">
                                        <span class="material-symbols-outlined text-title-lg md:text-headline-sm" aria-hidden="true">{{ $prodi['icon'] }}</span>
                                    </span>
                                    <div>
                                        <h3 class="font-title text-title-md md:text-title-lg text-light-on-surface">{{ $prodi['name'] }}</h3>
                                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $prodi['accreditation'] }} • {{ $prodi['credits'] }}</p>
                                    </div>
                                </header>
                                <p class="hidden sm:block font-body text-body-md text-light-on-surface-variant">{{ $prodi['description'] }}</p>
                            </div>
                            <span class="font-body text-label-md md:text-label-lg text-light-primary flex items-center justify-between">
                                <span class="hidden sm:inline">Lihat Kurikulum →</span>
                                <span class="sm:hidden material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="py-gutter-xl md:py-section-lg bg-light-surface-container-low md:bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-md md:text-label-lg text-light-secondary">Ekosistem Belajar</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">Fasilitas Pembelajaran Digital Terpadu</h2>
                <p class="font-body text-body-sm md:text-body-md text-light-on-surface-variant max-w-prose">
                    Seluruh mahasiswa mendapatkan akses penuh ke infrastruktur belajar modern tanpa biaya tambahan.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
                <div class="lg:col-span-6 order-2 lg:order-none grid grid-cols-2 gap-gutter-sm md:gap-gutter-md">
                    @foreach ($fasilitas as $item)
                        <a href="{{ route('fasilitas') }}" class="bg-light-surface-container-low md:bg-light-surface-container-low border border-light-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs hover:border-light-primary transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-light-primary text-title-lg md:text-headline-sm" aria-hidden="true">{{ $item['icon'] }}</span>
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $item['name'] }}</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $item['description'] }}</p>
                        </a>
                    @endforeach
                </div>

                <div class="lg:col-span-6 order-1 lg:order-none">
                    <div class="rounded-lg lg:rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                        <img src="{{ asset('images/facility_lms.jpg') }}" alt="Ruang Perpustakaan Digital dan Sentra Belajar Universitas Nusantara Jarak Jauh" class="w-full h-44 md:h-[400px] object-cover">
                    </div>
                </div>
            </div>

            <a href="{{ route('fasilitas') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-md md:text-label-lg text-light-primary hover:underline">
                <span>Lihat Semua Fasilitas</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </section>
@endsection
