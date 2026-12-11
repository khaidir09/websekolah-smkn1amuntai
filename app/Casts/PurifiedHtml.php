<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Mews\Purifier\Facades\Purifier;

/**
 * Membersihkan HTML (profil purifier `rich`) setiap kali atribut diisi, baik dari panel maupun API.
 * Nilai yang dibaca dari DB tidak diubah, jadi konten lama tetap tampil apa adanya sampai disimpan ulang.
 */
class PurifiedHtml implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        return $value;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        return trim((string) Purifier::clean((string) $value, 'rich'));
    }
}
