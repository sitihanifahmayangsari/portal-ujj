<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('item');

        return [
            'faq_category_id' => ['required', 'exists:faq_categories,id'],
            'question' => ['required', 'string', 'min:15', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:faqs,slug'.($id ? ','.$id : '')],
            'answer' => ['required', 'string', 'min:10'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'faq_category_id.required' => 'Kategori FAQ wajib dipilih.',
            'question.required' => 'Pertanyaan wajib diisi.',
            'question.min' => 'Pertanyaan wajib diisi minimal 15 karakter agar jelas bagi mahasiswa.',
            'answer.required' => 'Jawaban wajib diisi.',
            'is_published.required' => 'Status terbit wajib dipilih.',
            'slug.unique' => 'Slug sudah digunakan FAQ lain.',
        ];
    }
}
