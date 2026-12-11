<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Download extends Model
{
    use SoftDeletes, CleansUpFiles;

    protected $fillable = ['name', 'document'];

    protected array $fileColumns = ['document'];
}
