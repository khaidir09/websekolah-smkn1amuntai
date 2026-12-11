<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\CleansUpFiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Extracurricular extends Model
{
    use SoftDeletes, DispatchesContentChanged, CleansUpFiles;

    protected $fillable = ['name', 'mentor', 'photo', 'phone'];

    protected array $fileColumns = ['photo'];
}
