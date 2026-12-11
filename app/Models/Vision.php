<?php

namespace App\Models;

use App\Casts\PurifiedHtml;
use App\Models\Concerns\DispatchesContentChanged;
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
