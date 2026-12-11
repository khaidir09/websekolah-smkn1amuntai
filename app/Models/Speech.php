<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\CleansUpFiles;
use App\Casts\PurifiedHtml;
use Illuminate\Database\Eloquent\Model;

class Speech extends Model
{
    use DispatchesContentChanged, CleansUpFiles;

    protected $fillable = ['sambutan', 'photo'];

    protected array $fileColumns = ['photo'];

    protected function casts(): array
    {
        return [
            'sambutan' => PurifiedHtml::class,
        ];
    }
}
