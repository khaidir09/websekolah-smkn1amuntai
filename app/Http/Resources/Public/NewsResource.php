<?php

namespace App\Http\Resources\Public;

use App\Http\Resources\Public\Concerns\HasDetailMode;
use App\Models\News;
use App\Support\PublicFile;
use App\Support\PublicHtml;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin News */
class NewsResource extends JsonResource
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
            'photo_url' => PublicFile::url($this->photo),
            'description' => $this->when($this->detail(), fn () => PublicHtml::clean($this->description)),
            'link_facebook' => $this->when($this->detail(), fn () => $this->link_facebook),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
