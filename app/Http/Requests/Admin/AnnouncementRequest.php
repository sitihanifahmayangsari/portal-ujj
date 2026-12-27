<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AnnouncementRequest extends FormRequest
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
            'slug' => ['nullable', 'string', 'max:255', 'unique:announcements,slug'.($id ? ','.$id : '')],
            'badge' => ['required', 'string', 'max:50'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:20'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'body.required' => 'Isi pengumuman wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan pengumuman lain.',
        ];
    }
}
