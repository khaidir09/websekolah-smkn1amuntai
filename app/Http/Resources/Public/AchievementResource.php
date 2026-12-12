<?php

namespace App\Http\Resources\Public;

use App\Models\Achievement;
use App\Support\PublicFile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Achievement */
class AchievementResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'tingkat' => $this->tingkat,
            'year' => $this->year,
            'photo_url' => PublicFile::url($this->photo),
        ];
    }
}
