<?php

namespace App\Http\Resources\Public;

use App\Models\Facility;
use App\Support\PublicHtml;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Facility */
class FacilityResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => PublicHtml::clean($this->description),
            'galleries' => GalleryPhotoResource::collection($this->whenLoaded('galleries')),
        ];
    }
}
