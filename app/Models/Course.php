<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use DispatchesContentChanged;

    protected $fillable = ['name', 'category'];

    public function elearnings(): HasMany
    {
        return $this->hasMany(Elearning::class, 'courses_id');
    }
}
