@extends('layouts.public')

@section('title', $item['title'].' — Universitas Nusantara Jarak Jauh')

@section('content')
    <section class="py-gutter-xl md:py-section-sm">
        <div class="max-w-5xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <x-breadcrumb :items="['Beranda' => route('home'), 'Pengumuman' => route('pengumuman'), $item['title'] => null]" />

            <header class="flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="px-gutter-md py-gutter-xs rounded-full {{ $item['badge'] === 'Penting' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-tertiary-container text-light-on-tertiary-container' }} font-body text-label-md">{{ $item['badge'] }}</span>
                    <x-tanggal :value="$item['published_at']" class="font-body text-body-sm text-light-on-surface-variant" />
                </div>
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                    {{ $item['title'] }}
                </h1>
                <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant">
                    {{ $item['excerpt'] }}
                </p>
            </header>

            <div class="bg-light-surface-container-low border border-light-outline-variant rounded-xl p-gutter-lg md:p-gutter-xl">
                <x-content-blocks :blocks="$item['body']" />
            </div>

            <a href="{{ route('pengumuman') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:underline w-fit">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Pengumuman</span>
            </a>

            @if ($terkait->isNotEmpty())
                <div class="flex flex-col gap-gutter-md pt-gutter-lg border-t border-light-outline-variant">
                    <h2 class="font-headline text-headline-sm text-light-primary">Pengumuman Lainnya</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                        @foreach ($terkait as $related)
                            <a href="{{ route('pengumuman.detail', $related['slug']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs hover:border-light-primary transition-colors duration-state-change">
                                <x-tanggal :value="$related['published_at']" short class="font-body text-label-sm text-light-secondary" />
                                <h3 class="font-title text-title-md text-light-on-surface">{{ $related['title'] }}</h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
