<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Casts\PurifiedHtml;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class History extends Model
{
    use SoftDeletes, DispatchesContentChanged;

    protected $fillable = ['year', 'description'];

    protected function casts(): array
    {
        return [
            'description' => PurifiedHtml::class,
        ];
    }
}
