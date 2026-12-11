<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agenda extends Model
{
    use DispatchesContentChanged, SoftDeletes;

    protected $fillable = ['name', 'date', 'time', 'location'];
}
