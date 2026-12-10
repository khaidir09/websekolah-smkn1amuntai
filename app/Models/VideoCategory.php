<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VideoCategory extends Model
{
    use SoftDeletes;

    protected $fillable = ['name'];

    public function videos(): HasMany
    {
        return $this->hasMany(VideoItem::class, 'video_categories_id');
    }
}
