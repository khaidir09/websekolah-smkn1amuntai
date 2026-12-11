<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\CleansUpFiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityGallery extends Model
{
    use DispatchesContentChanged, CleansUpFiles;

    protected $fillable = ['photos', 'facilities_id'];

    protected array $fileColumns = ['photos'];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facilities_id');
    }
}
