<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoItem extends Model
{
    protected $fillable = [
        'name', 'videos', 'video_categories_id'
    ];
    
    protected $hidden = [

    ];

    public function videocategory ()
    {
        return $this->belongsTo(VideoCategory::class, 'video_categories_id', 'id');
    }
}