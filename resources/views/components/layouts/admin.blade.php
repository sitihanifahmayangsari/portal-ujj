@php
    $menu = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'url' => route('admin.dashboard'), 'pattern' => 'admin', 'exact' => true],
        ['label' => 'Berita', 'icon' => 'newspaper', 'url' => route('admin.konten.index', ['resource' => 'berita']), 'pattern' => 'admin/konten/berita*'],
        ['label' => 'Pengumuman', 'icon' => 'campaign', 'url' => route('admin.konten.index', ['resource' => 'pengumuman']), 'pattern' => 'admin/konten/pengumuman*'],
        ['label' => 'Kategori FAQ', 'icon' => 'category', 'url' => route('admin.konten.index', ['resource' => 'kategori-faq']), 'pattern' => 'admin/konten/kategori-faq*'],
        ['label' => 'FAQ', 'icon' => 'quiz', 'url' => route('admin.konten.index', ['resource' => 'faq']), 'pattern' => 'admin/konten/faq*'],
        ['label' => 'Program Studi', 'icon' => 'menu_book', 'url' => route('admin.master.index', ['resource' => 'program-studi']), 'pattern' => 'admin/master/program-studi*', 'adminOnly' => true],
        ['label' => 'Fasilitas', 'icon' => 'hub', 'url' => route('admin.master.index', ['resource' => 'fasilitas']), 'pattern' => 'admin/master/fasilitas*', 'adminOnly' => true],
        ['label' => 'Profil Kampus', 'icon' => 'account_balance', 'url' => route('admin.profile.edit'), 'pattern' => 'admin/profil*', 'adminOnly' => true],
        ['label' => 'Pengguna', 'icon' => 'group', 'url' => route('admin.users.index'), 'pattern' => 'admin/pengguna*', 'adminOnly' => true],
    ];
    $isAdmin = auth()->user()?->role === \App\Models\User::ROLE_ADMIN;
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Panel Admin' }} — Universitas Nusantara Jarak Jauh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased" x-data="{ drawer: false }">
    <div class="min-h-screen flex">
        <aside class="hidden lg:flex w-64 shrink-0 min-h-screen bg-light-primary text-light-on-primary flex-col justify-between border-r border-light-primary-container">
            <div class="flex flex-col gap-gutter-lg p-gutter-lg">
                <div class="flex items-center gap-gutter-sm pb-gutter-md border-b border-light-primary-container">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-accent text-on-accent">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">school</span>
                    </span>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md text-light-on-primary leading-tight">Admin UNJJ</span>
                        <span class="font-body text-label-sm text-light-on-primary-container">Panel Pengelola</span>
                    </div>
                </div>

                <nav aria-label="Menu Admin" class="flex flex-col gap-gutter-xs">
                    @foreach ($menu as $entry)
                        @if (empty($entry['adminOnly']) || $isAdmin)
                            @php($active = ! empty($entry['exact']) ? request()->is($entry['pattern']) : request()->is($entry['pattern']))
                            <a href="{{ $entry['url'] }}"
                               @class([
                                   'flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-body text-label-lg',
                                   'bg-accent text-on-accent' => $active,
                                   'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' => ! $active,
                               ])
                               @if ($active) aria-current="page" @endif>
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $entry['icon'] }}</span>
                                <span>{{ $entry['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </nav>
            </div>

            <div class="p-gutter-lg border-t border-light-primary-container flex flex-col gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-light-primary-container text-accent font-headline text-label-lg">
                        {{ collect(explode(' ', auth()->user()->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}
                    </span>
                    <div class="flex flex-col min-w-0">
                        <span class="font-title text-label-lg text-light-on-primary truncate">{{ auth()->user()->name }}</span>
                        <span class="font-body text-label-sm text-light-on-primary-container">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-gutter-xs font-body text-label-md text-light-on-primary-container hover:text-accent pt-gutter-xs cursor-pointer">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 bg-light-primary text-light-on-primary lg:bg-light-surface-container-lowest lg:text-light-on-surface border-b border-light-primary-container lg:border-light-outline-variant">
                <div class="px-gutter-md lg:px-gutter-xl py-gutter-md flex items-center justify-between gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm min-w-0">
                        <button type="button" @click="drawer = !drawer" aria-label="Buka menu admin" :aria-expanded="drawer" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary-container text-light-on-primary">
                            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">menu</span>
                        </button>
                        <div class="flex flex-col min-w-0">
                            <h1 class="font-headline text-title-lg lg:text-headline-md text-light-on-primary lg:text-light-primary truncate">{{ $title ?? 'Dashboard Admin' }}</h1>
                            <p class="hidden lg:block font-body text-body-sm text-light-on-surface-variant">{{ $subtitle ?? 'Kelola informasi dan layanan portal UNJJ.' }}</p>
                        </div>
                    </div>
                    <a href="{{ route('home') }}" class="hidden lg:inline-flex items-center gap-gutter-xs font-body text-label-md text-light-primary hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                        <span>Lihat Situs Publik</span>
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="lg:hidden">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-gutter-xs font-body text-label-md text-accent cursor-pointer">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>

                <nav x-show="drawer" x-cloak x-transition aria-label="Menu Admin Seluler" class="lg:hidden px-gutter-md pb-gutter-md flex flex-col gap-gutter-xs bg-light-primary border-t border-light-primary-container">
                    @foreach ($menu as $entry)
                        @if (empty($entry['adminOnly']) || $isAdmin)
                            @php($active = ! empty($entry['exact']) ? request()->is($entry['pattern']) : request()->is($entry['pattern']))
                            <a href="{{ $entry['url'] }}"
                               @class([
                                   'flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded font-body text-label-md',
                                   'bg-accent text-on-accent' => $active,
                                   'text-light-on-primary-container' => ! $active,
                               ])>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $entry['icon'] }}</span>
                                <span>{{ $entry['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm rounded font-body text-label-md text-light-on-primary-container cursor-pointer">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </nav>
            </header>

            <main class="flex-1 p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
                @if (session('status'))
                    <div role="status" class="bg-success-container border border-success rounded-lg p-gutter-md flex items-center gap-gutter-sm font-body text-body-sm text-on-success-container">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">check_circle</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="bg-light-error-container border border-light-error rounded-lg p-gutter-md flex items-center gap-gutter-sm font-body text-body-sm text-light-on-error-container">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
