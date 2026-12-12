<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetencyGallery extends Model
{
    use CleansUpFiles, DispatchesContentChanged;

    protected $fillable = ['photos', 'competencies_id'];

    protected array $fileColumns = ['photos'];

    /** @return BelongsTo<Competency, $this> */
    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class, 'competencies_id');
    }
}
