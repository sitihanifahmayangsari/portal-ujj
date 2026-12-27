<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\FaqCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'sort_order'])]
class FaqCategory extends Model
{
    /** @use HasFactory<FaqCategoryFactory> */
    use HasFactory, HasUniqueSlug;

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    protected function slugSourceValue(): string
    {
        return (string) $this->name;
    }
}
