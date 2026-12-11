<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\CleansUpFiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetencyGallery extends Model
{
    use DispatchesContentChanged, CleansUpFiles;

    protected $fillable = ['photos', 'competencies_id'];

    protected array $fileColumns = ['photos'];

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class, 'competencies_id');
    }
}
