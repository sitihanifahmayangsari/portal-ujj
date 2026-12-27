@extends('layouts.public')

@section('title', 'Berita — Universitas Nusantara Jarak Jauh')

@section('content')
    <x-page-header
        eyebrow="Kabar Kampus"
        title="Berita Terbaru"
        description="Ikuti perkembangan akademik, inovasi pembelajaran, dan kabar komunitas Universitas Nusantara Jarak Jauh."
    />

    <section class="py-gutter-xl md:py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($items as $item)
                    <x-news-card :item="$item" />
                @endforeach
            </div>

            <x-pagination :paginator="$items" />
        </div>
    </section>
@endsection
