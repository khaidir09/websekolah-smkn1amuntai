<?php

namespace App\Http\Resources\Public;

use App\Models\History;
use App\Support\PublicHtml;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin History */
class HistoryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'year' => $this->year,
            'description' => PublicHtml::clean($this->description),
        ];
    }
}
