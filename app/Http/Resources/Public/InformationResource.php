<?php

namespace App\Http\Resources\Public;

use App\Http\Resources\Public\Concerns\HasDetailMode;
use App\Models\Information;
use App\Support\PublicFile;
use App\Support\PublicHtml;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Information */
class InformationResource extends JsonResource
{
    use HasDetailMode;

    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => PublicHtml::excerpt($this->description),
            'document_url' => PublicFile::url($this->document),
            'description' => $this->when($this->detail(), fn () => PublicHtml::clean($this->description)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
