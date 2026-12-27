<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\FacilityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'description', 'image_path', 'icon', 'long_description', 'features'])]
class Facility extends Model
{
    /** @use HasFactory<FacilityFactory> */
    use HasFactory, HasUniqueSlug;

    protected function casts(): array
    {
        return [
            'features' => 'array',
        ];
    }

    protected function slugSourceValue(): string
    {
        return (string) $this->name;
    }
}
