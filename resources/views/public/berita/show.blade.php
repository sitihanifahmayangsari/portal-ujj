@extends('layouts.public')

@section('title', $item['title'].' — Universitas Nusantara Jarak Jauh')

@section('content')
    <section class="py-gutter-xl md:py-section-sm">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <article class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <x-breadcrumb :items="['Beranda' => route('home'), 'Berita' => route('berita'), $item['title'] => null]" />

                <header class="flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-md">{{ $item['category'] }}</span>
                        <x-tanggal :value="$item['published_at']" class="font-body text-body-sm text-light-on-surface-variant" />
                        <span class="font-body text-body-sm text-light-on-surface-variant">• {{ $item['read_minutes'] }} menit baca</span>
                    </div>
                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                        {{ $item['title'] }}
                    </h1>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        Oleh <strong class="text-light-on-surface">{{ $item['author'] }}</strong> • {{ $item['location'] }}
                    </p>
                </header>

                <figure class="flex flex-col gap-gutter-xs">
                    <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                        <img src="{{ asset($item['image_path']) }}" alt="{{ $item['title'] }}" class="w-full h-52 md:h-[400px] object-cover">
                    </div>
                    @if (! empty($item['caption']))
                        <figcaption class="font-body text-body-sm text-light-on-surface-variant">{{ $item['caption'] }}</figcaption>
                    @endif
                </figure>

                <x-content-blocks :blocks="$item['body']" />

                <a href="{{ route('berita') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:underline w-fit">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Berita</span>
                </a>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-light-primary">Berita Terkait</h2>
                    @foreach ($terkait as $related)
                        <a href="{{ route('berita.detail', $related['slug']) }}" class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change">
                            <img src="{{ asset($related['image_path']) }}" alt="{{ $related['title'] }}" class="w-full h-36 object-cover" loading="lazy">
                            <div class="p-gutter-md flex flex-col gap-gutter-xs">
                                <x-tanggal :value="$related['published_at']" short class="font-body text-label-sm text-light-secondary" />
                                <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-primary">{{ $related['title'] }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>
@endsection
