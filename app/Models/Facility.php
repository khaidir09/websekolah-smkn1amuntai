<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facility extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'slug'];

    public function galleries(): HasMany
    {
        return $this->hasMany(FacilityGallery::class, 'facilities_id');
    }
}
