<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetencyGallery extends Model
{
    protected $fillable = [
        'photos', 'competencies_id'
    ];
    
    protected $hidden = [

    ];

    public function competency ()
    {
        return $this->belongsTo(Competency::class, 'competencies_id', 'id');
    }
}