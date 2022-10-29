<?php

namespace App\Models;

use App\Models\Course;
use App\Models\Competency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Elearning extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['judul_materi', 'courses_id', 'class', 'competencies_id', 'users_id', 'document'];

    protected $hidden = [

    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'courses_id', 'id');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'users_id');
    }

    public function competency()
    {
        return $this->belongsTo(Competency::class, 'competencies_id', 'id');
    }
}
