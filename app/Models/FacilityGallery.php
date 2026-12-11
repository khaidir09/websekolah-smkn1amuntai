<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityGallery extends Model
{
    protected $fillable = ['photos', 'facilities_id'];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facilities_id');
    }
}
