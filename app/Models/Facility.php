<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facility extends Model
{
    use HasSlug, SoftDeletes;

    protected string $slugFrom = 'name';

    protected $fillable = ['name', 'description', 'slug'];

    public function galleries(): HasMany
    {
        return $this->hasMany(FacilityGallery::class, 'facilities_id');
    }
}
