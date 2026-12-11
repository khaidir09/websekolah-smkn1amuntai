<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\CleansUpFiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use SoftDeletes, DispatchesContentChanged, CleansUpFiles;

    protected $fillable = ['title', 'photo', 'url'];

    protected array $fileColumns = ['photo'];
}
