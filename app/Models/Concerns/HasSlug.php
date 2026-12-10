<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Mengisi kolom `slug` dari kolom `$slugFrom` saat model dibuat atau saat kolom sumber berubah.
 * Slug lama tidak disentuh selama kolom sumber tetap, agar URL `{id}/{slug}` yang sudah tersebar tetap hidup.
 * Slug tidak dibuat unik karena baris ditentukan oleh `{id}`.
 *
 * Model pemakai wajib mendeklarasikan `protected string $slugFrom`.
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::saving(function (self $model) {
            if (! $model->exists || $model->isDirty($model->slugFrom)) {
                $model->slug = Str::slug((string) $model->{$model->slugFrom});
            }
        });
    }
}
