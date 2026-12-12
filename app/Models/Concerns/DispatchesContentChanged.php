<?php

namespace App\Models\Concerns;

use App\Events\ContentChanged;

/** Memicu ContentChanged setiap kali model konten publik disimpan atau dihapus. */
trait DispatchesContentChanged
{
    protected static function bootDispatchesContentChanged(): void
    {
        static::saved(fn (self $model) => ContentChanged::dispatch($model->getTable(), (int) $model->getKey(), 'saved'));
        static::deleted(fn (self $model) => ContentChanged::dispatch($model->getTable(), (int) $model->getKey(), 'deleted'));
    }
}
