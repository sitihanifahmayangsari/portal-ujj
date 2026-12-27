<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name', 'slug', 'degree', 'description', 'accreditation',
    'credits', 'duration', 'icon', 'overview', 'curriculum', 'career',
])]
class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory, HasUniqueSlug;

    protected function casts(): array
    {
        return [
            'curriculum' => 'array',
            'career' => 'array',
        ];
    }

    protected function slugSourceValue(): string
    {
        return (string) $this->name;
    }
}
