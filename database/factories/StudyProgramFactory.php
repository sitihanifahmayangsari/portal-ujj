<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<StudyProgram> */
class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;

    public function definition(): array
    {
        return [
            'name' => 'S1 '.fake()->unique()->words(2, true),
            'slug' => Str::slug('prodi-'.fake()->unique()->words(2, true)),
            'degree' => 'S1',
            'description' => fake()->sentence(12),
            'accreditation' => 'Akreditasi Unggul',
            'credits' => '144 SKS',
            'duration' => '8 Semester',
            'icon' => 'menu_book',
            'overview' => fake()->paragraph(),
            'curriculum' => ['Analisis Sistem & Bisnis', 'Basis Data Lanjutan'],
            'career' => ['Analis Sistem', 'Manajer Proyek Digital'],
        ];
    }
}
