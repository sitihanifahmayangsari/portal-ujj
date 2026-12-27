<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function (self $model): void {
            if (! empty($model->slug)) {
                return;
            }

            $source = $model->slugSourceValue();
            $base = Str::slug($source) ?: 'item';
            $slug = $base;
            $suffix = 2;

            while (static::query()
                ->where('slug', $slug)
                ->when($model->exists, fn ($query) => $query->whereKeyNot($model->getKey()))
                ->exists()) {
                $slug = $base.'-'.$suffix;
                $suffix++;
            }

            $model->slug = $slug;
        });
    }

    abstract protected function slugSourceValue(): string;
}
