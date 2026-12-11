<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Resources\Public\RegionResource;
use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Wilayah BPS untuk dropdown bertingkat. Tabel wilayah di produksi tidak punya primary key,
 * jadi hasilnya di-DISTINCT agar baris ganda tidak tampil dua kali.
 */
class RegionController
{
    /** Semua provinsi. */
    public function provinces(): AnonymousResourceCollection
    {
        return $this->list(Province::query());
    }

    /** Kabupaten/kota dalam satu provinsi. Provinsi tak dikenal menghasilkan list kosong. */
    public function regencies(string $province): AnonymousResourceCollection
    {
        return $this->list(Regency::query()->where('province_id', $province));
    }

    /** Kecamatan dalam satu kabupaten/kota. */
    public function districts(string $regency): AnonymousResourceCollection
    {
        return $this->list(District::query()->where('regency_id', $regency));
    }

    private function list(Builder $query): AnonymousResourceCollection
    {
        return RegionResource::collection($query->select(['id', 'name'])->distinct()->orderBy('name')->orderBy('id')->get());
    }
}
