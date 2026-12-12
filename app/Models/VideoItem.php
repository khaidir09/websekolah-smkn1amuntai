<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoItem extends Model
{
    use DispatchesContentChanged;

    protected $fillable = ['name', 'videos', 'video_categories_id'];

    /** @return BelongsTo<VideoCategory, $this> */
    public function videoCategory(): BelongsTo
    {
        return $this->belongsTo(VideoCategory::class, 'video_categories_id');
    }
}
