<?php

namespace App\Models;

use App\Casts\PurifiedHtml;
use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;

class Speech extends Model
{
    use CleansUpFiles, DispatchesContentChanged;

    protected $fillable = ['sambutan', 'photo'];

    protected array $fileColumns = ['photo'];

    protected function casts(): array
    {
        return [
            'sambutan' => PurifiedHtml::class,
        ];
    }
}
