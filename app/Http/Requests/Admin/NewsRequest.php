<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('item');

        return [
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:news,slug'.($id ? ','.$id : '')],
            'category' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:20'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'caption' => ['nullable', 'string', 'max:500'],
            'author' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:100'],
            'read_minutes' => ['nullable', 'integer', 'min:1', 'max:30'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan berita lain.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'image.mimes' => 'Gambar harus berformat jpg, png, atau webp.',
        ];
    }
}
