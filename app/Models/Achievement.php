<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\CleansUpFiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Achievement extends Model
{
    use SoftDeletes, DispatchesContentChanged, CleansUpFiles;

    protected $fillable = ['name', 'tingkat', 'year', 'photo'];

    protected array $fileColumns = ['photo'];
}
