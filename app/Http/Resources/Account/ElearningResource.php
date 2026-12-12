<?php

namespace App\Http\Resources\Account;

use App\Models\Elearning;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Elearning */
class ElearningResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->judul_materi,
            'teacher' => $this->user?->name,
            'class' => $this->class,
            'competency' => $this->competency?->name,
            'published_at' => $this->created_at?->toIso8601String(),
            'file_url' => route('api.v1.elearnings.file', $this->resource),
        ];
    }
}
