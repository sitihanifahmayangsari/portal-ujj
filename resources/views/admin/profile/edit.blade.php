<x-layouts.admin title="Profil Kampus" subtitle="Atur hero, sambutan rektor, visi-misi, dan kontak resmi kampus.">
    <h2 class="font-headline text-title-lg text-light-primary">Form Pengaturan Profil Kampus</h2>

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

        <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
            @csrf
            @method('PUT')

            @php
                $inputClass = 'w-full min-h-11 px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary focus:outline-none';
            @endphp

            <fieldset class="flex flex-col gap-gutter-md border-b border-light-outline-variant pb-gutter-lg">
                <legend class="font-headline text-headline-sm text-light-primary">Banner Hero</legend>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Lencana Hero</span>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $site->hero_badge) }}" class="{{ $inputClass }}">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Judul Hero <span class="text-light-error">*</span></span>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $site->hero_title) }}" required class="{{ $inputClass }}">
                    @error('hero_title') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Subjudul Hero <span class="text-light-error">*</span></span>
                    <textarea name="hero_subtitle" rows="4" required class="{{ $inputClass }}">{{ old('hero_subtitle', $site->hero_subtitle) }}</textarea>
                    @error('hero_subtitle') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Gambar Hero</span>
                    @if ($site->hero_image_path)
                        <img src="{{ \App\Support\Media::url($site->hero_image_path) }}" alt="Gambar hero saat ini" class="w-full max-w-sm h-40 object-cover rounded-lg border border-light-outline-variant">
                    @endif
                    <input type="file" name="hero_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
                    <span class="font-body text-body-sm text-light-on-surface-variant">jpg, png, atau webp; maksimal 2 MB.</span>
                    @error('hero_image') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
                </label>
            </fieldset>

            <fieldset class="flex flex-col gap-gutter-md border-b border-light-outline-variant pb-gutter-lg">
                <legend class="font-headline text-headline-sm text-light-primary">Sambutan Rektor</legend>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Judul Sambutan</span>
                    <input type="text" name="welcome_title" value="{{ old('welcome_title', $site->welcome_title) }}" class="{{ $inputClass }}">
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Sambutan <span class="text-light-error">*</span></span>
                    <textarea name="welcome_text" rows="5" required class="{{ $inputClass }}">{{ old('welcome_text', $site->welcome_text) }}</textarea>
                    @error('welcome_text') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Paragraf Tambahan</span>
                    <textarea name="welcome_subtext" rows="3" class="{{ $inputClass }}">{{ old('welcome_subtext', $site->welcome_subtext) }}</textarea>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-lg text-light-on-surface">Nama Rektor</span>
                        <input type="text" name="rector_name" value="{{ old('rector_name', $site->rector_name) }}" class="{{ $inputClass }}">
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-lg text-light-on-surface">Jabatan</span>
                        <input type="text" name="rector_title" value="{{ old('rector_title', $site->rector_title) }}" class="{{ $inputClass }}">
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-lg text-light-on-surface">Periode</span>
                        <input type="text" name="rector_period" value="{{ old('rector_period', $site->rector_period) }}" class="{{ $inputClass }}">
                    </label>
                </div>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Foto Rektor</span>
                    @if ($site->rector_image_path)
                        <img src="{{ \App\Support\Media::url($site->rector_image_path) }}" alt="Foto rektor saat ini" class="w-40 h-48 object-cover object-top rounded-lg border border-light-outline-variant">
                    @endif
                    <input type="file" name="rector_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
                    <span class="font-body text-body-sm text-light-on-surface-variant">jpg, png, atau webp; maksimal 2 MB.</span>
                    @error('rector_image') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
                </label>
            </fieldset>

            <fieldset class="flex flex-col gap-gutter-md border-b border-light-outline-variant pb-gutter-lg">
                <legend class="font-headline text-headline-sm text-light-primary">Visi &amp; Misi</legend>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Visi <span class="text-light-error">*</span></span>
                    <textarea name="vision" rows="3" required class="{{ $inputClass }}">{{ old('vision', $site->vision) }}</textarea>
                    @error('vision') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Misi <span class="text-light-error">*</span></span>
                    <textarea name="mission" rows="6" required class="{{ $inputClass }}">{{ old('mission', $site->mission) }}</textarea>
                    @error('mission') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
                </label>
            </fieldset>

            <fieldset class="flex flex-col gap-gutter-md">
                <legend class="font-headline text-headline-sm text-light-primary">Kontak Footer</legend>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-body text-label-lg text-light-on-surface">Alamat</span>
                    <textarea name="address" rows="2" class="{{ $inputClass }}">{{ old('address', $site->address) }}</textarea>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-lg text-light-on-surface">Email Resmi</span>
                        <input type="email" name="email" value="{{ old('email', $site->email) }}" class="{{ $inputClass }}">
                        @error('email') <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span> @enderror
                    </label>
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-lg text-light-on-surface">Telepon</span>
                        <input type="text" name="phone" value="{{ old('phone', $site->phone) }}" class="{{ $inputClass }}">
                    </label>
                </div>
            </fieldset>

            <div class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-end gap-gutter-md">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-11 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-xl py-gutter-sm min-h-11 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan Profil</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
