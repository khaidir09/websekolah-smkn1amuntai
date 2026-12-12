<?php

namespace App\Http\Resources\Account;

use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Download */
class DownloadResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'extension' => strtolower(pathinfo((string) $this->document, PATHINFO_EXTENSION)) ?: null,
            'published_at' => $this->created_at?->toIso8601String(),
            'file_url' => route('api.v1.downloads.file', $this->resource),
        ];
    }
}
