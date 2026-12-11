<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * Konten publik berubah. Didengar `PurgeFrontendCache` (purge cache SSR Nuxt).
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
