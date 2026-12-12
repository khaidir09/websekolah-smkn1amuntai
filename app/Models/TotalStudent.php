<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Support\StudentStats;
use Illuminate\Database\Eloquent\Model;

class TotalStudent extends Model
{
    use DispatchesContentChanged;

    protected $fillable = ['x_mm', 'x_tkj', 'x_bdp', 'x_akl', 'x_otkp', 'x_fkk', 'xi_mm', 'xi_tkj', 'xi_bdp', 'xi_akl', 'xi_otkp', 'xi_fkk', 'xii_mm', 'xii_tkj', 'xii_bdp', 'xii_akl', 'xii_otkp', 'xii_fkk'];

    /** Isian manual hanya cadangan bila API SIM belum pernah berhasil; cache beranda tetap dibuang agar langsung terpakai. */
    protected static function booted(): void
    {
        static::saved(fn () => StudentStats::forget());
    }
}
