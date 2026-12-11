<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use CleansUpFiles, DispatchesContentChanged, SoftDeletes;

    protected $fillable = ['title', 'photo', 'url'];

    protected array $fileColumns = ['photo'];
}
