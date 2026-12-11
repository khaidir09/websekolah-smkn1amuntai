<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Extracurricular extends Model
{
    use CleansUpFiles, DispatchesContentChanged, SoftDeletes;

    protected $fillable = ['name', 'mentor', 'photo', 'phone'];

    protected array $fileColumns = ['photo'];
}
