<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasUniqueSlug
{
    /**
     * Boot the HasUniqueSlug trait for the model.
     */
    public static function bootHasUniqueSlug(): void
    {
        static::creating(function ($model) {
            $source = $model->name ?? $model->title ?? $model->slug ?? '';
            // Judul yang hanya berisi simbol menghasilkan slug kosong, jadi diberi nama cadangan.
            $baseSlug = Str::slug($source) ?: 'tanpa-judul';
            $slug = $baseSlug;
            $count = 2;

            while (static::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$count}";
                $count++;
            }

            $model->slug = $slug;
        });

        static::updating(function ($model) {
            if ($model->isDirty('slug')) {
                $model->slug = $model->getOriginal('slug');
            }
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
