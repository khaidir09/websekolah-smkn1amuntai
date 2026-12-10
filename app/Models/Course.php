<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = ['name', 'category'];

    public function elearnings(): HasMany
    {
        return $this->hasMany(Elearning::class, 'courses_id');
    }
}
