<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('item');

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:facilities,slug'.($id ? ','.$id : '')],
            'description' => ['required', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:50'],
            'long_description' => ['nullable', 'string'],
            'features' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'description.required' => 'Deskripsi singkat wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan fasilitas lain.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'image.mimes' => 'Gambar harus berformat jpg, png, atau webp.',
        ];
    }
}
