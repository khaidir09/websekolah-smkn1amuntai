<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Competency extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'muatan', 'prospek', 'photo'];

    public function galleries(): HasMany
    {
        return $this->hasMany(CompetencyGallery::class, 'competencies_id');
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(User::class, 'competencies_id');
    }
}
