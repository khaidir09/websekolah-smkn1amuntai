<?php

namespace App\Models;

use App\Casts\PurifiedHtml;
use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class History extends Model
{
    use DispatchesContentChanged, SoftDeletes;

    protected $fillable = ['year', 'description'];

    protected function casts(): array
    {
        return [
            'description' => PurifiedHtml::class,
        ];
    }
}
