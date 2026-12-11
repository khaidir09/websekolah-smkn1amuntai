<?php

namespace App\Http\Resources\Public;

use App\Models\Extracurricular;
use App\Support\PublicFile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Extracurricular */
class ExtracurricularResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'mentor' => $this->mentor,
            'phone' => $this->phone,
            'photo_url' => PublicFile::url($this->photo),
        ];
    }
}
