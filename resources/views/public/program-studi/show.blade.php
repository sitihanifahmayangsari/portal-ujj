@extends('layouts.public')

@section('title', $item['name'].' — Universitas Nusantara Jarak Jauh')

@section('content')
    <section class="py-gutter-xl md:py-section-sm">
        <div class="max-w-5xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <x-breadcrumb :items="['Beranda' => route('home'), 'Program Studi' => route('program-studi'), $item['name'] => null]" />

            <header class="flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-md">
                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-md bg-light-primary text-light-on-primary">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $item['icon'] }}</span>
                    </span>
                    <div>
                        <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm">{{ $item['degree'] }}</span>
                        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-primary text-balance">{{ $item['name'] }}</h1>
                    </div>
                </div>
                <div class="flex flex-wrap gap-gutter-md font-body text-body-sm text-light-on-surface-variant">
                    <span>{{ $item['accreditation'] }}</span>
                    <span>•</span>
                    <span>{{ $item['credits'] }}</span>
                    <span>•</span>
                    <span>{{ $item['duration'] }}</span>
                </div>
                <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant max-w-prose">{{ $item['overview'] }}</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md lg:gap-gutter-lg">
                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-light-primary flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">menu_book</span>
                        Kurikulum Utama
                    </h2>
                    <ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                        @foreach ($item['curriculum'] as $course)
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-light-primary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                                <span>{{ $course }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-light-primary flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">work</span>
                        Prospek Karier
                    </h2>
                    <ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                        @foreach ($item['career'] as $career)
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-light-primary text-title-md shrink-0" aria-hidden="true">arrow_forward</span>
                                <span>{{ $career }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="bg-light-primary-container text-light-on-primary rounded-xl p-gutter-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-sm text-accent">Tertarik dengan program ini?</h2>
                    <p class="font-body text-body-sm md:text-body-md text-light-on-primary-container">Temukan jawaban seputar pendaftaran dan perkuliahan di Pusat Bantuan.</p>
                </div>
                <a href="{{ route('bantuan', ['kategori' => 'pendaftaran']) }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-accent text-on-accent font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change shrink-0">
                    <span>Kunjungi Pusat Bantuan</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <a href="{{ route('program-studi') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:underline w-fit">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Program Studi</span>
            </a>
        </div>
    </section>
@endsection
