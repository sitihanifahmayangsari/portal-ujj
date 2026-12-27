@php($site = \App\Models\SiteSetting::first())
<footer class="bg-light-primary text-light-on-primary pt-section-sm pb-gutter-xl border-t border-light-primary-container">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-xl">
        <div class="hidden md:grid grid-cols-12 gap-gutter-xl">
            <div class="col-span-4 flex flex-col gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-md bg-accent text-on-accent">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                    </span>
                    <span class="font-headline text-title-lg text-light-on-primary">Universitas Nusantara Jarak Jauh</span>
                </div>
                <p class="font-body text-body-sm text-light-on-primary-container max-w-prose">
                    Universitas jarak jauh modern yang membuka akses pendidikan tinggi bermutu ke seluruh pelosok Indonesia.
                </p>
            </div>

            <div class="col-span-3 flex flex-col gap-gutter-sm">
                <h2 class="font-title text-title-md text-accent">Tautan Akademik</h2>
                <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
                    <li><a href="{{ route('visi-misi') }}" class="hover:text-light-on-primary">Visi-Misi UNJJ</a></li>
                    <li><a href="{{ route('program-studi') }}" class="hover:text-light-on-primary">Program Studi</a></li>
                    <li><a href="{{ route('berita') }}" class="hover:text-light-on-primary">Berita &amp; Pengumuman</a></li>
                    <li><a href="{{ route('fasilitas') }}" class="hover:text-light-on-primary">Fasilitas Digital</a></li>
                </ul>
            </div>

            <div class="col-span-2 flex flex-col gap-gutter-sm">
                <h2 class="font-title text-title-md text-accent">Bantuan</h2>
                <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
                    <li><a href="{{ route('bantuan') }}" class="hover:text-light-on-primary">Pusat Bantuan FAQ</a></li>
                    <li><a href="{{ route('pengumuman') }}" class="hover:text-light-on-primary">Pengumuman Resmi</a></li>
                    <li><a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}" class="hover:text-light-on-primary">Portal Admin</a></li>
                </ul>
            </div>

            <div class="col-span-3 flex flex-col gap-gutter-sm">
                <h2 class="font-title text-title-md text-accent">Kontak Resmi</h2>
                <p class="font-body text-body-sm text-light-on-primary-container">{{ $site?->address ?: 'Jl. Pendidikan Digital No. 88, Jakarta Selatan' }}</p>
                <p class="font-body text-body-sm text-light-on-primary-container">{{ $site?->email ?: 'halo@unjj.ac.id' }}</p>
                <p class="font-body text-body-sm text-light-on-primary-container tabular-nums">{{ $site?->phone ?: '(021) 5000-2026' }}</p>
            </div>
        </div>

        <div class="flex flex-col gap-gutter-lg md:hidden">
            <div class="flex items-center gap-gutter-sm">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-md bg-accent text-on-accent">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                </span>
                <span class="font-headline text-title-lg text-light-on-primary">Universitas Nusantara Jarak Jauh</span>
            </div>
            <p class="font-body text-body-sm text-light-on-primary-container">
                {{ $site?->address ?: 'Jl. Pendidikan Digital No. 88, Jakarta Selatan' }} • {{ $site?->email ?: 'halo@unjj.ac.id' }}
            </p>
            <div class="flex flex-wrap gap-gutter-md font-body text-label-md text-light-on-primary-container">
                <a href="{{ route('visi-misi') }}" class="hover:text-light-on-primary">Visi-Misi</a>
                <a href="{{ route('program-studi') }}" class="hover:text-light-on-primary">Program Studi</a>
                <a href="{{ route('bantuan') }}" class="hover:text-light-on-primary">Pusat Bantuan</a>
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}" class="hover:text-light-on-primary">Portal Admin</a>
            </div>
        </div>

        <div class="pt-gutter-lg border-t border-light-primary-container flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
            <span>© 2026 Universitas Nusantara Jarak Jauh (UNJJ). Seluruh hak cipta dilindungi.</span>
            <span>Terakreditasi Unggul • Pendidikan Jarak Jauh</span>
        </div>
    </div>
</footer>
