<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $fillable = ['sambutan', 'photo', 'visi', 'misi', 'tujuan', 'sasaran', 'lambang', 'lagu', 'jam', 'kalender', 'kelas_10', 'kelas_10_mm', 'kelas_10_tkj', 'kelas_10_bdp', 'kelas_10_akl', 'kelas_10_otkp', 'kelas_10_fkk', 'kelas_11', 'kelas_11_mm', 'kelas_11_tkj', 'kelas_11_bdp', 'kelas_11_akl', 'kelas_11_otkp', 'kelas_11_fkk', 'kelas_12', 'kelas_12_mm', 'kelas_12_tkj', 'kelas_12_bdp', 'kelas_12_akl', 'kelas_12_otkp', 'kelas_12_fkk'];

    protected $hidden = [

    ];
}
