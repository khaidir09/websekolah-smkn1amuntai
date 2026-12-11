<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Casts\PurifiedHtml;
use Illuminate\Database\Eloquent\Model;

class Vision extends Model
{
    use DispatchesContentChanged;

    protected $fillable = ['visi', 'misi', 'tujuan', 'sasaran'];

    protected function casts(): array
    {
        return [
            'misi' => PurifiedHtml::class,
            'tujuan' => PurifiedHtml::class,
            'sasaran' => PurifiedHtml::class,
        ];
    }
}
