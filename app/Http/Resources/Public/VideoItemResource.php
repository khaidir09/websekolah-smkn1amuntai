<?php

namespace App\Http\Resources\Public;

use App\Models\VideoItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin VideoItem */
class VideoItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'embed_url' => $this->videos,
        ];
    }
}
