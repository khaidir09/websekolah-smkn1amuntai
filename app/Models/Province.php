<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Wilayah dengan kode BPS (char) — data dari IndoRegion 3.0. */
class Province extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $keyType = 'string';

    /** @return HasMany<Regency, $this> */
    public function regencies(): HasMany
    {
        return $this->hasMany(Regency::class, 'province_id');
    }
}
