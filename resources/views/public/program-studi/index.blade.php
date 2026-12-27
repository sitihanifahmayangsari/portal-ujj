@extends('layouts.public')

@section('title', 'Program Studi — Universitas Nusantara Jarak Jauh')

@section('content')
    <x-page-header
        eyebrow="Pilihan Karier & Keilmuan"
        title="Program Studi"
        description="Pilihan program sarjana dan magister yang dirancang fleksibel, terakreditasi, dan relevan dengan kebutuhan industri."
    />

    <section class="py-gutter-xl md:py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($items as $prodi)
                    <a href="{{ route('program-studi.detail', $prodi['slug']) }}" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change">
                        <div class="flex flex-col gap-gutter-sm">
                            <header class="flex items-center gap-gutter-md">
                                <span class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-light-primary text-light-on-primary shrink-0">
                                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $prodi['icon'] }}</span>
                                </span>
                                <div>
                                    <h2 class="font-title text-title-lg text-light-on-surface">{{ $prodi['name'] }}</h2>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $prodi['accreditation'] }} • {{ $prodi['credits'] }}</p>
                                </div>
                            </header>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $prodi['description'] }}</p>
                        </div>
                        <span class="inline-flex items-center gap-gutter-xs font-body text-label-lg text-light-primary">
                            <span>Lihat Kurikulum</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </span>
                    </a>
                @endforeach
            </div>

            <x-pagination :paginator="$items" />
        </div>
    </section>
@endsection
