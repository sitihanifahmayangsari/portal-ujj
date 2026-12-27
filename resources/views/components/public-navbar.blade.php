@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'home', 'pattern' => 'home'],
        ['label' => 'Visi-Misi', 'route' => 'visi-misi', 'pattern' => 'visi-misi'],
        ['label' => 'Berita', 'route' => 'berita', 'pattern' => 'berita*'],
        ['label' => 'Pengumuman', 'route' => 'pengumuman', 'pattern' => 'pengumuman*'],
        ['label' => 'Program Studi', 'route' => 'program-studi', 'pattern' => 'program-studi*'],
        ['label' => 'Fasilitas', 'route' => 'fasilitas', 'pattern' => 'fasilitas*'],
        ['label' => 'Pusat Bantuan', 'route' => 'bantuan', 'pattern' => 'bantuan*'],
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-30 bg-light-primary text-light-on-primary border-b border-light-primary-container">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg h-16 flex items-center justify-between gap-gutter-sm lg:gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0">
            <span class="inline-flex items-center justify-center w-9 h-9 lg:w-10 lg:h-10 rounded-md bg-accent text-on-accent">
                <span class="material-symbols-outlined text-title-lg lg:text-headline-sm" aria-hidden="true">school</span>
            </span>
            <div class="flex flex-col">
                <span class="font-headline text-title-md text-light-on-primary leading-tight">UNJJ</span>
                <span class="font-body text-label-sm text-light-on-primary-container">Universitas Nusantara Jarak Jauh</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-md">
            @foreach ($navItems as $item)
                @php($active = request()->routeIs($item['pattern']))
                <a href="{{ route($item['route']) }}"
                   @class([
                       'font-body text-label-md py-1 border-b-2 transition-colors duration-state-change',
                       'text-accent border-accent' => $active,
                       'text-light-on-primary border-transparent hover:text-accent' => ! $active,
                   ])
                   @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}" class="hidden lg:inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded bg-accent text-on-accent font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span>Portal Admin</span>
            </a>
            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-label="Buka menu navigasi"
                    aria-controls="mobile-nav-drawer"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary-container text-light-on-primary hover:bg-light-tertiary transition-colors duration-state-change">
                <span class="material-symbols-outlined text-headline-sm" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <nav id="mobile-nav-drawer"
         aria-label="Menu navigasi seluler"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-surface-enter duration-surface-enter"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-surface-exit duration-surface-exit"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden px-gutter-md pb-gutter-md flex-col gap-gutter-xs bg-light-primary border-t border-light-primary-container">
        @foreach ($navItems as $item)
            @php($active = request()->routeIs($item['pattern']))
            <a href="{{ route($item['route']) }}"
               @class([
                   'px-gutter-sm py-gutter-sm rounded font-body text-label-lg',
                   'bg-light-primary-container text-accent' => $active,
                   'text-light-on-primary' => ! $active,
               ])
                @if ($active) aria-current="page" @endif>{{ $item['label'] }}</a>
        @endforeach
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}" class="px-gutter-sm py-gutter-sm rounded bg-accent text-on-accent font-body text-label-lg">Portal Admin</a>
    </nav>
</header>
