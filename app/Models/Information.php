<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Information extends Model
{
    use HasSlug, SoftDeletes;

    protected string $slugFrom = 'title';

    protected $fillable = ['title', 'slug', 'description', 'document'];
}
