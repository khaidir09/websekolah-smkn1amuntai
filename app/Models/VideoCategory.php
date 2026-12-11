<?php

namespace App\Models;

use App\Models\Concerns\DispatchesContentChanged;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VideoCategory extends Model
{
    use HasSlug, SoftDeletes, DispatchesContentChanged;

    protected string $slugFrom = 'name';

    protected $fillable = ['name'];

    public function videos(): HasMany
    {
        return $this->hasMany(VideoItem::class, 'video_categories_id');
    }
}
