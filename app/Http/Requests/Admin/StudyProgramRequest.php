<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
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
            'slug' => ['nullable', 'string', 'max:255', 'unique:study_programs,slug'.($id ? ','.$id : '')],
            'degree' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string', 'max:500'],
            'accreditation' => ['nullable', 'string', 'max:100'],
            'credits' => ['nullable', 'string', 'max:50'],
            'duration' => ['nullable', 'string', 'max:50'],
            'icon' => ['nullable', 'string', 'max:50'],
            'overview' => ['nullable', 'string'],
            'curriculum' => ['nullable', 'string'],
            'career' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'description.required' => 'Deskripsi singkat wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan program studi lain.',
        ];
    }
}
