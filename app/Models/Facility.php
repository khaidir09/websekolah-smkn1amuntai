<?php

namespace App\Models;

use App\Casts\PurifiedHtml;
use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Facility extends Model
{
    use DispatchesContentChanged, HasSlug, SoftDeletes;

    protected string $slugFrom = 'name';

    protected $fillable = ['name', 'description', 'slug'];

    protected function casts(): array
    {
        return [
            'description' => PurifiedHtml::class,
        ];
    }

    /** @return HasMany<FacilityGallery, $this> */
    public function galleries(): HasMany
    {
        return $this->hasMany(FacilityGallery::class, 'facilities_id');
    }
}
