<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class News extends Model
{
    use HasSlug, HasFactory, SoftDeletes;

    protected string $slugFrom = 'title';

    protected $fillable = ['title', 'description', 'photo', 'link_facebook', 'slug'];
}
