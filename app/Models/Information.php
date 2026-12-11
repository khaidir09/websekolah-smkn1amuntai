<?php

namespace App\Models;

use App\Casts\PurifiedHtml;
use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Information extends Model
{
    use CleansUpFiles, DispatchesContentChanged, HasFactory, HasSlug, SoftDeletes;

    protected string $slugFrom = 'title';

    protected $fillable = ['title', 'slug', 'description', 'document'];

    protected array $fileColumns = ['document'];

    protected function casts(): array
    {
        return [
            'description' => PurifiedHtml::class,
        ];
    }
}
