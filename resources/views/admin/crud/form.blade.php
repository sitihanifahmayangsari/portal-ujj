@php
    $isEdit = $item !== null;
    $action = $isEdit
        ? route($def['route'].'.update', ['resource' => $resource, 'item' => $item->id])
        : route($def['route'].'.store', ['resource' => $resource]);
@endphp
<x-layouts.admin :title="($isEdit ? 'Ubah ' : 'Tambah ').$def['singular']" :subtitle="'Formulir '.$def['title'].' Portal UNJJ.'">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ? 'Ubah ' : 'Form Tambah '.$def['singular'] }}</h2>
        <a href="{{ route($def['route'].'.index', ['resource' => $resource]) }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-body text-label-md hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar {{ $def['title'] }}</span>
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

        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            @foreach ($def['fields'] as $field)
                @php
                    $name = $field['name'];
                    $label = $field['label'];
                    $value = $values[$name] ?? '';
                    $options = isset($field['options']) && is_callable($field['options']) ? ($field['options'])() : ($field['options'] ?? []);
                    $inputClass = 'w-full min-h-11 px-gutter-md py-gutter-sm rounded bg-light-surface-container-lowest border text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:ring-2 focus:outline-none '.($errors->has($name) ? 'border-2 border-light-error focus:border-light-error focus:ring-light-error' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary');
                @endphp

                @if ($field['type'] === 'radio')
                    <fieldset class="flex flex-col gap-gutter-sm">
                        <legend class="font-body text-label-lg text-light-on-surface mb-gutter-xs">{{ $label }} @if (! empty($field['required'])) <span class="text-light-error">*</span> @endif</legend>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            @foreach ($options as $optionValue => $optionLabel)
                                <label class="flex items-center gap-gutter-sm p-gutter-md rounded-lg border cursor-pointer {{ (string) $value === (string) $optionValue ? 'border-light-primary bg-light-tertiary-container' : 'border-light-outline-variant bg-light-surface-container-lowest' }}">
                                    <input type="radio" name="{{ $name }}" value="{{ $optionValue }}" @checked((string) $value === (string) $optionValue) class="text-light-primary focus:ring-light-primary">
                                    <span class="flex flex-col">
                                        <span class="font-title text-title-md text-light-on-surface">{{ $optionLabel }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @if (! empty($field['help']))
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $field['help'] }}</p>
                        @endif
                        @error($name)
                            <p role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                        @enderror
                    </fieldset>
                @elseif ($field['type'] === 'image')
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-lg text-light-on-surface">{{ $label }}</span>
                        @if ($imageUrl)
                            <img src="{{ \App\Support\Media::url($imageUrl) }}" alt="Gambar saat ini" class="w-full max-w-sm h-44 object-cover rounded-lg border border-light-outline-variant">
                            <p class="font-body text-body-sm text-light-on-surface-variant">Gambar saat ini. Pilih berkas baru untuk menggantinya.</p>
                        @endif
                        <input type="file" name="{{ $name }}" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="{{ $inputClass }}">
                        @if (! empty($field['help']))
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $field['help'] }}</span>
                        @endif
                        @error($name)
                            <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                        @enderror
                    </label>
                @else
                    <label class="flex flex-col gap-gutter-xs">
                        <span class="font-body text-label-lg text-light-on-surface">{{ $label }} @if (! empty($field['required'])) <span class="text-light-error">*</span> @endif</span>

                        @if ($field['type'] === 'textarea')
                            <textarea name="{{ $name }}" rows="{{ $field['rows'] ?? 5 }}" placeholder="{{ $field['placeholder'] ?? '' }}" @required(! empty($field['required'])) class="{{ $inputClass }}">{{ $value }}</textarea>
                        @elseif ($field['type'] === 'select')
                            <select name="{{ $name }}" @required(! empty($field['required'])) class="{{ $inputClass }}">
                                <option value="">Pilih {{ strtolower($label) }}...</option>
                                @foreach ($options as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="{{ $field['type'] }}" name="{{ $name }}" value="{{ $value }}" placeholder="{{ $field['placeholder'] ?? '' }}" @required(! empty($field['required'])) class="{{ $inputClass }}">
                        @endif

                        @if (! empty($field['help']))
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $field['help'] }}</span>
                        @endif
                        @error($name)
                            <span role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</span>
                        @enderror
                    </label>
                @endif
            @endforeach

            <div class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-end gap-gutter-md">
                <a href="{{ route($def['route'].'.index', ['resource' => $resource]) }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-11 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-xl py-gutter-sm min-h-11 rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-primary-container transition-colors duration-state-change cursor-pointer">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
