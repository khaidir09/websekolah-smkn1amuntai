<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use CleansUpFiles, DispatchesContentChanged;

    protected $fillable = ['document'];

    protected array $fileColumns = ['document'];
}
