@extends('layouts.public')

@section('title', 'Pusat Bantuan & FAQ — Universitas Nusantara Jarak Jauh')

@section('content')
    <section class="bg-light-primary text-light-on-primary py-gutter-xl md:py-section-sm">
        <div class="max-w-4xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col items-center text-center gap-gutter-sm md:gap-gutter-md">
            <span class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-accent font-body text-label-md">
                Layanan Informasi Mahasiswa
            </span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                Pusat Bantuan &amp; FAQ
            </h1>
            <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container max-w-prose">
                Temukan jawaban cepat seputar pendaftaran, perkuliahan daring, pembayaran biaya kuliah, hingga pelaksanaan ujian akhir.
            </p>

            <form x-data="{ q: @js($q) }" x-ref="searchForm" method="GET" action="{{ route('bantuan') }}" class="w-full max-w-2xl pt-gutter-sm">
                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory['slug'] }}">
                @endif
                <div class="relative flex items-center text-light-on-surface">
                    <span aria-hidden="true" class="material-symbols-outlined absolute left-3 md:left-4 text-light-on-surface-variant text-title-lg md:text-headline-sm pointer-events-none">search</span>
                    <input id="faq-search"
                           type="search"
                           name="q"
                           x-model="q"
                           x-on:input.debounce.400ms="$refs.searchForm.requestSubmit()"
                           value="{{ $q }}"
                           placeholder="Cari pertanyaan, misalnya: kartu ujian atau Virtual Account..."
                           aria-label="Cari pertanyaan FAQ"
                           class="w-full min-h-[48px] md:min-h-[52px] pl-10 md:pl-12 pr-24 md:pr-32 py-gutter-sm rounded-lg bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:border-accent focus:ring-2 focus:ring-accent focus:outline-none">
                    <button type="submit" class="absolute right-2 inline-flex items-center justify-center px-gutter-md py-gutter-xs min-h-9 rounded bg-light-primary text-light-on-primary font-body text-label-md hover:bg-light-primary-container transition-colors duration-state-change">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="py-gutter-xl md:py-section-lg bg-light-surface">
        <div class="max-w-4xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg md:gap-gutter-xl">
            <div class="flex flex-wrap items-center justify-between gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-xs md:gap-gutter-sm" role="tablist" aria-label="Filter kategori FAQ">
                    <a href="{{ route('bantuan', array_filter(['q' => $q])) }}"
                       @class([
                           'px-gutter-md py-gutter-xs md:py-gutter-sm rounded-full font-body text-label-md md:text-label-lg transition-colors duration-state-change',
                           'bg-light-primary text-light-on-primary' => ! $activeCategory,
                           'bg-light-surface-container-low text-light-on-surface border border-light-outline-variant hover:bg-light-tertiary-container' => $activeCategory,
                       ])
                       @if (! $activeCategory) aria-selected="true" @endif>Semua</a>

                    @foreach ($categories as $category)
                        @php($active = $activeCategory && $activeCategory['slug'] === $category['slug'])
                        <a href="{{ route('bantuan', array_filter(['kategori' => $category['slug'], 'q' => $q])) }}"
                           @class([
                               'px-gutter-md py-gutter-xs md:py-gutter-sm rounded-full font-body text-label-md md:text-label-lg transition-colors duration-state-change',
                               'bg-light-primary text-light-on-primary' => $active,
                               'bg-light-surface-container-low text-light-on-surface border border-light-outline-variant hover:bg-light-tertiary-container' => ! $active,
                           ])
                           @if ($active) aria-selected="true" @endif>{{ $category['name'] }}</a>
                    @endforeach
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
                    Menampilkan {{ $faqs->count() }} dari {{ $faqs->total() }} pertanyaan
                </p>
            </div>

            @if ($faqs->isNotEmpty())
                <div x-data="{ open: 0 }" class="flex flex-col gap-gutter-sm">
                    @foreach ($faqs as $index => $faq)
                        <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden">
                            <button type="button"
                                    @click="open = open === {{ $index }} ? null : {{ $index }}"
                                    :aria-expanded="open === {{ $index }}"
                                    class="w-full text-left flex items-start md:items-center justify-between gap-gutter-sm md:gap-gutter-md px-gutter-md md:px-gutter-lg py-gutter-md cursor-pointer hover:bg-light-surface-container-low transition-colors duration-state-change">
                                <span class="flex flex-col md:flex-row md:items-center gap-gutter-xs md:gap-gutter-sm">
                                    <span class="w-fit px-gutter-sm py-gutter-xs rounded-full {{ $faq['category_name'] === 'Pembayaran' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-tertiary-container text-light-on-tertiary-container' }} font-body text-label-sm shrink-0">{{ $faq['category_name'] }}</span>
                                    <span class="font-title text-title-md text-light-on-surface">{{ $faq['question'] }}</span>
                                </span>
                                <span class="material-symbols-outlined text-light-primary text-title-lg md:text-headline-sm transition-transform duration-state-change shrink-0"
                                      :class="open === {{ $index }} ? 'rotate-180' : ''"
                                      aria-hidden="true">expand_more</span>
                            </button>
                            <div x-show="open === {{ $index }}"
                                 x-cloak
                                 x-transition:enter="transition ease-surface-enter duration-surface-enter"
                                 x-transition:enter-start="opacity-0 -translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-surface-exit duration-surface-exit"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 -translate-y-1"
                                 class="px-gutter-md md:px-gutter-lg pb-gutter-md md:pb-gutter-lg pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-gutter-sm">
                                <p class="font-body text-body-sm md:text-body-md text-light-on-surface-variant">{{ $faq['answer'] }}</p>
                                <a href="{{ route('bantuan.detail', $faq['slug']) }}" class="inline-flex items-center gap-gutter-xs font-body text-label-md md:text-label-lg text-light-primary hover:underline w-fit">
                                    <span>Lihat Detail FAQ</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <x-pagination :paginator="$faqs" />
            @else
                <div class="bg-light-surface-container-low border border-light-outline-variant rounded-xl p-gutter-lg md:p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
                    <span class="inline-flex items-center justify-center w-12 h-12 md:w-14 md:h-14 rounded-full bg-light-tertiary-container text-light-on-tertiary-container">
                        <span class="material-symbols-outlined text-headline-sm md:text-headline-md" aria-hidden="true">search_off</span>
                    </span>
                    <div class="flex flex-col gap-gutter-xs max-w-md mx-auto">
                        <h2 class="font-headline text-title-lg md:text-headline-sm text-light-primary">Pertanyaan tidak ditemukan</h2>
                        <p class="font-body text-body-sm md:text-body-md text-light-on-surface-variant">
                            Maaf, belum ada FAQ yang cocok dengan kata kunci atau kategori yang Anda cari. Coba gunakan kata kunci lain yang lebih umum.
                        </p>
                    </div>
                    <a href="{{ route('bantuan') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm min-h-11 rounded bg-light-primary text-light-on-primary font-body text-label-md md:text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">refresh</span>
                        <span>Tampilkan Semua FAQ</span>
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
