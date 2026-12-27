@php($title = 'Masuk Portal Admin')
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Universitas Nusantara Jarak Jauh</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col justify-between" x-data="{ showPassword: false }">
        <header class="px-gutter-md lg:px-gutter-xl py-gutter-lg flex items-center justify-between gap-gutter-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-md bg-light-primary text-accent">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">school</span>
                </span>
                <div class="flex flex-col">
                    <span class="font-headline text-title-md text-light-primary leading-tight">Universitas Nusantara Jarak Jauh</span>
                    <span class="font-body text-label-sm text-light-on-surface-variant">Portal Pengelola Konten</span>
                </div>
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-body text-label-md lg:text-label-lg text-light-primary hover:underline shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span class="hidden sm:inline">Kembali ke Beranda</span>
            </a>
        </header>

        <main class="flex-1 flex items-center justify-center px-gutter-md py-gutter-xl">
            <div class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-lg lg:p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="inline-flex w-fit items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm">
                        Akses Terbatas Admin
                    </span>
                    <h1 class="font-headline text-headline-md text-light-primary">Masuk Portal Admin</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Gunakan akun administrator resmi untuk mengelola FAQ, berita, dan pengumuman portal.
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="bg-light-error-container border border-light-error rounded-lg p-gutter-md flex items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-light-on-error-container text-title-lg shrink-0" aria-hidden="true">error</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <p class="font-title text-title-md text-light-on-error-container">Periksa kembali isian formulir</p>
                            @foreach ($errors->all() as $error)
                                <p class="font-body text-body-sm text-light-on-error-container">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.attempt') }}" class="flex flex-col gap-gutter-md">
                    @csrf

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-lg text-light-on-surface">Email Institusi</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-lg pointer-events-none">mail</span>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@unjj.test" inputmode="email" autocomplete="username" required class="w-full min-h-[44px] pl-10 pr-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none" @if ($errors->has('email')) aria-invalid="true" @endif>
                        </div>
                    </label>

                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-lg text-light-on-surface">Kata Sandi</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-title-lg pointer-events-none">lock</span>
                            <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required class="w-full min-h-[44px] pl-10 pr-10 py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none">
                            <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute right-3 text-light-on-surface-variant hover:text-light-primary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'">visibility</span>
                            </button>
                        </div>
                    </label>

                    <label class="inline-flex items-center gap-gutter-xs cursor-pointer w-fit">
                        <input type="checkbox" name="remember" value="1" class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                        <span class="font-body text-body-sm text-light-on-surface-variant">Ingat sesi saya</span>
                    </label>

                    <button type="submit" class="mt-gutter-xs w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-12 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change cursor-pointer">
                        <span>Masuk ke Dashboard</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    </button>
                </form>

                <div class="pt-gutter-md border-t border-light-outline-variant flex items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                    <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">verified_user</span>
                    <span>Akses hanya untuk akun admin dan editor yang terdaftar.</span>
                </div>
            </div>
        </main>

        <footer class="px-gutter-xl py-gutter-md text-center font-body text-body-sm text-light-on-surface-variant">
            © 2026 Universitas Nusantara Jarak Jauh • Unit Sistem Informasi
        </footer>
    </div>
</body>
</html>
