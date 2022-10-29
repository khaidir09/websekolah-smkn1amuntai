<?php

namespace App\Models;

use App\Models\User;
use App\Models\CompetencyGallery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Competency extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description', 'muatan', 'prospek', 'photo'];

    protected $hidden = [

    ];

    public function galleries()
    {
        return $this->hasMany(CompetencyGallery::class, 'competencies_id', 'id');
    }

    public function teachers()
    {
        return $this->hasMany(User::class, 'competencies_id', 'id');
    }
}
