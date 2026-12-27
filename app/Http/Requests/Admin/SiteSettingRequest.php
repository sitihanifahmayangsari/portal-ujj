<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hero_badge' => ['nullable', 'string', 'max:150'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'welcome_title' => ['nullable', 'string', 'max:255'],
            'welcome_text' => ['required', 'string'],
            'welcome_subtext' => ['nullable', 'string'],
            'rector_name' => ['nullable', 'string', 'max:150'],
            'rector_title' => ['nullable', 'string', 'max:150'],
            'rector_period' => ['nullable', 'string', 'max:100'],
            'rector_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'address' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'hero_title.required' => 'Judul hero wajib diisi.',
            'welcome_text.required' => 'Sambutan rektor wajib diisi.',
            'vision.required' => 'Visi wajib diisi.',
            'mission.required' => 'Misi wajib diisi.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'image.mimes' => 'Gambar harus berformat jpg, png, atau webp.',
        ];
    }
}
