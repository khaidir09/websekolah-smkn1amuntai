<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\CleansUpFiles;
use Illuminate\Database\Eloquent\Model;

class Rule extends Model
{
    use DispatchesContentChanged, CleansUpFiles;

    protected $fillable = ['document'];

    protected array $fileColumns = ['document'];
}
