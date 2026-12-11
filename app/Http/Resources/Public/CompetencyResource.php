<?php

namespace App\Http\Resources\Public;

use App\Models\Competency;
use App\Support\PublicHtml;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/** @mixin Competency */
class CompetencyResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => PublicHtml::clean($this->description),
            'muatan' => PublicHtml::clean($this->muatan),
            'prospek' => PublicHtml::clean($this->prospek),
            'galleries' => GalleryPhotoResource::collection($this->whenLoaded('galleries')),
            'teachers' => PersonResource::collection($this->whenLoaded('teachers')),
        ];
    }
}
