@php
    $isEdit = $item !== null;
    $action = $isEdit ? route('admin.users.update', $item->id) : route('admin.users.store');
@endphp
<x-layouts.admin :title="($isEdit ? 'Ubah' : 'Tambah').' Pengguna'" subtitle="Manajemen akun admin dan editor.">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ? 'Ubah Pengguna' : 'Form Tambah Pengguna' }}</h2>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-body text-label-md hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Pengguna</span>
        </a>
    </div>

    <div class="max-w-3xl bg-light-surface-container-lowest border border-light-outline-variant rounded-xl p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
        @if ($errors->any())
            <div role="alert" class="bg-light-error-container border border-light-error rounded-lg p-gutter-md flex items-start gap-gutter-sm">
                <span class="material-symbols-outlined text-light-on-error-container text-title-lg shrink-0" aria-hidden="true">error</span>
                <div class="flex flex-col gap-gutter-xs">
                    <p class="font-title text-title-md text-light-on-error-container">Periksa kembali isian formulir</p>
                    <ul class="list-disc pl-5 flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-error-container">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ $action }}" class="flex flex-col gap-gutter-lg">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg text-light-on-surface">Nama <span class="text-light-error">*</span></span>
                <input type="text" name="name" value="{{ old('name', $item?->name) }}" required class="w-full min-h-11 px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none">
                @error('name') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg text-light-on-surface">Email <span class="text-light-error">*</span></span>
                <input type="email" name="email" value="{{ old('email', $item?->email) }}" required class="w-full min-h-11 px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none">
                @error('email') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg text-light-on-surface">Peran <span class="text-light-error">*</span></span>
                <select name="role" required class="w-full min-h-11 px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none">
                    <option value="">Pilih peran...</option>
                    <option value="admin" @selected(old('role', $item?->role) === 'admin')>Admin</option>
                    <option value="editor" @selected(old('role', $item?->role) === 'editor')>Editor</option>
                </select>
                @error('role') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg text-light-on-surface">Kata Sandi @if (! $isEdit) <span class="text-light-error">*</span> @endif</span>
                <input type="password" name="password" @required(! $isEdit) autocomplete="new-password" placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}" class="w-full min-h-11 px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none">
                @error('password') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg text-light-on-surface">Konfirmasi Kata Sandi @if (! $isEdit) <span class="text-light-error">*</span> @endif</span>
                <input type="password" name="password_confirmation" @required(! $isEdit) autocomplete="new-password" placeholder="Ulangi kata sandi" class="w-full min-h-11 px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none">
            </label>

            <div class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-end gap-gutter-md">
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-11 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-xl py-gutter-sm min-h-11 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
