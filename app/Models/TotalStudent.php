<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TotalStudent extends Model
{
    use HasFactory;

    protected $fillable = ['x_mm', 'x_tkj', 'x_bdp', 'x_akl', 'x_otkp', 'x_fkk', 'xi_mm', 'xi_tkj', 'xi_bdp', 'xi_akl', 'xi_otkp', 'xi_fkk', 'xii_mm', 'xii_tkj', 'xii_bdp', 'xii_akl', 'xii_otkp', 'xii_fkk'];

    protected $hidden = [

    ];
}
