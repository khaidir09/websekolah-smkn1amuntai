<?php

namespace App\Models;

use App\Models\VideoItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VideoCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name'];

    protected $hidden = [

    ];

    public function videos()
    {
        return $this->hasMany(VideoItem::class, 'video_categories_id', 'id');
    }
}
