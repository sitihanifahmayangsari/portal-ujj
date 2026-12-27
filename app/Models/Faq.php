<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['faq_category_id', 'question', 'slug', 'answer', 'is_published'])]
class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory, HasUniqueSlug;

    public function category(): BelongsTo
    {
        return $this->belongsTo(FaqCategory::class, 'faq_category_id');
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    protected function slugSourceValue(): string
    {
        return (string) $this->question;
    }
}
