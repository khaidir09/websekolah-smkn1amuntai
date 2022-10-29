<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['jabatan', 'users_id'];

    protected $hidden = [

    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'users_id');
    }
}
