@extends('layouts.public')

@section('title', $item['question'].' — Pusat Bantuan UNJJ')

@section('content')
    <section class="py-gutter-xl md:py-section-sm">
        <div class="max-w-4xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <x-breadcrumb :items="[
                'Beranda' => route('home'),
                'Pusat Bantuan' => route('bantuan'),
                $item['category_name'] => route('bantuan', ['kategori' => $item['category_slug']]),
                $item['question'] => null,
            ]" />

            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="px-gutter-md py-gutter-xs rounded-full {{ $item['category_name'] === 'Pembayaran' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-tertiary-container text-light-on-tertiary-container' }} font-body text-label-md">{{ $item['category_name'] }}</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Pertanyaan yang Sering Diajukan</span>
                </div>
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary text-balance">
                    {{ $item['question'] }}
                </h1>
                <div class="pt-gutter-md border-t border-light-outline-variant">
                    <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty">
                        {{ $item['answer'] }}
                    </p>
                </div>
                <div class="pt-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
                    <a href="{{ route('bantuan', ['kategori' => $item['category_slug']]) }}" class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke {{ $item['category_name'] }}</span>
                    </a>
                    <a href="{{ route('bantuan') }}" class="font-body text-label-md md:text-label-lg text-light-secondary hover:underline">Lihat Semua FAQ</a>
                </div>
            </article>

            @if ($terkait->isNotEmpty())
                <div class="flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-light-primary">Pertanyaan Terkait di {{ $item['category_name'] }}</h2>
                    <div class="flex flex-col gap-gutter-sm">
                        @foreach ($terkait as $related)
                            <a href="{{ route('bantuan.detail', $related['slug']) }}" class="bg-light-surface-container-low border border-light-outline-variant rounded-lg p-gutter-md flex items-center justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change">
                                <span class="font-title text-title-md text-light-on-surface">{{ $related['question'] }}</span>
                                <span class="material-symbols-outlined text-light-primary text-title-lg shrink-0" aria-hidden="true">chevron_right</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
