@extends('layouts.public')

@section('title', 'Visi-Misi — Universitas Nusantara Jarak Jauh')

@section('content')
    <x-page-header
        eyebrow="Identitas & Arah Institusi"
        title="Visi, Misi, dan Tujuan UNJJ"
        description="Komitmen Universitas Nusantara Jarak Jauh dalam memperluas akses pendidikan tinggi berkualitas dan inklusif di seluruh Indonesia."
    />

    <section class="py-gutter-xl md:py-section-lg bg-light-surface">
        <div class="max-w-5xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="bg-light-primary-container text-light-on-primary rounded-xl p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-accent text-on-accent">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">visibility</span>
                    </span>
                    <h2 class="font-headline text-headline-md text-accent">Visi Universitas</h2>
                </div>
                <p class="font-headline text-title-md md:text-headline-sm text-light-on-primary text-pretty">
                    {{ $site['vision'] }}
                </p>
            </div>

            <div class="flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-md md:text-label-lg text-light-secondary">Langkah Strategis</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Misi Universitas Nusantara Jarak Jauh</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md md:gap-gutter-lg items-stretch">
                    @foreach ($site['missions'] as $mission)
                        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex gap-gutter-md items-start">
                            <span class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-light-primary text-accent shrink-0">
                                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $mission['icon'] }}</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-md md:text-title-lg text-light-on-surface">{{ $mission['title'] }}</h3>
                                <p class="font-body text-body-sm md:text-body-md text-light-on-surface-variant">{{ $mission['text'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="bg-light-surface-container-low border border-light-outline-variant rounded-xl p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md text-light-primary">Nilai Inti UNJJ</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                    @foreach ($site['values'] as $index => $value)
                        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
                            <span class="px-gutter-sm py-gutter-xs w-fit rounded-full {{ $index === 0 ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-tertiary-container text-light-on-tertiary-container' }} font-body text-label-sm">{{ $value['badge'] }}</span>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $value['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
