<?php

namespace App\Http\Resources\Public;

use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Provinsi, kabupaten/kota, atau kecamatan (kode BPS). Ketiga tabel berkolom sama,
 * jadi Province cukup sebagai tipe untuk dokumentasi.
 *
 * @mixin Province
 */
class RegionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
