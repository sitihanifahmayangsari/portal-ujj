<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\NewsFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id', 'title', 'slug', 'category', 'excerpt', 'body',
    'image_path', 'caption', 'author', 'location', 'read_minutes', 'published_at',
])]
class News extends Model
{
    /** @use HasFactory<NewsFactory> */
    use HasFactory, HasUniqueSlug;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function casts(): array
    {
        return [
            'body' => 'array',
            'published_at' => 'datetime',
        ];
    }

    protected function slugSourceValue(): string
    {
        return (string) $this->title;
    }
}
