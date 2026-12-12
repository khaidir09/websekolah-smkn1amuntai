<?php

namespace App\Models;

use App\Casts\PurifiedHtml;
use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Competency extends Model
{
    use DispatchesContentChanged, HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description', 'muatan', 'prospek'];

    protected function casts(): array
    {
        return [
            'description' => PurifiedHtml::class,
            'muatan' => PurifiedHtml::class,
            'prospek' => PurifiedHtml::class,
        ];
    }

    /** @return HasMany<CompetencyGallery, $this> */
    public function galleries(): HasMany
    {
        return $this->hasMany(CompetencyGallery::class, 'competencies_id');
    }

    /** @return HasMany<User, $this> */
    public function teachers(): HasMany
    {
        return $this->hasMany(User::class, 'competencies_id');
    }
}
