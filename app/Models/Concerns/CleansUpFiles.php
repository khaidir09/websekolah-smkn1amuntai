<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

/**
 * Menghapus file di disk `public` saat kolom file diganti atau record dihapus (termasuk soft delete,
 * karena panel tidak menyediakan restore). Model pemakai mendeklarasikan `protected array $fileColumns`.
 */
trait CleansUpFiles
{
    protected static function bootCleansUpFiles(): void
    {
        static::updated(function (self $model) {
            foreach ($model->fileColumns as $column) {
                if ($model->wasChanged($column)) {
                    self::deletePublicFile($model->getOriginal($column));
                }
            }
        });

        static::deleted(function (self $model) {
            foreach ($model->fileColumns as $column) {
                self::deletePublicFile($model->getAttribute($column));
            }
        });
    }

    private static function deletePublicFile(mixed $path): void
    {
        // Hanya path relatif di bawah assets/; jangan pernah menyentuh path lain.
        if (is_string($path) && str_starts_with($path, 'assets/') && ! str_contains($path, '..')) {
            Storage::disk('public')->delete($path);
        }
    }
}
