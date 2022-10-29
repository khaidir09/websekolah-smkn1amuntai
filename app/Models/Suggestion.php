<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Suggestion extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'phone_number', 'saran'];

    protected $hidden = [

    ];
}
