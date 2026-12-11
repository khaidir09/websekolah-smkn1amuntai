<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Konten publik berubah. Listener purge cache SSR Nuxt (`/api/_purge`) ditambahkan di Fase 5.
 *
 * @param  string  $type  nama tabel model, misalnya `news`
 * @param  string  $action  `saved` atau `deleted`
 */
class ContentChanged
{
    use Dispatchable;

    public function __construct(
        public readonly string $type,
        public readonly int $id,
        public readonly string $action,
    ) {}
}
