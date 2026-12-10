<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetencyGallery extends Model
{
    protected $fillable = ['photos', 'competencies_id'];

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class, 'competencies_id');
    }
}
