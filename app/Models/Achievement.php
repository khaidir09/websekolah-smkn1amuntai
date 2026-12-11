<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Achievement extends Model
{
    use CleansUpFiles, DispatchesContentChanged, SoftDeletes;

    protected $fillable = ['name', 'tingkat', 'year', 'photo'];

    protected array $fileColumns = ['photo'];
}
