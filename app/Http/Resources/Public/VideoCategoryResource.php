<?php

namespace App\Http\Resources\Public;

use App\Models\VideoCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin VideoCategory */
class VideoCategoryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'videos_count' => $this->whenCounted('videos'),
            'videos' => VideoItemResource::collection($this->whenLoaded('videos')),
        ];
    }
}
