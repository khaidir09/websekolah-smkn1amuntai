<?php

namespace App\Http\Resources\Public;

use App\Models\User;
use App\Support\PublicFile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Identitas minimal pengguna untuk halaman publik (struktur organisasi, guru program keahlian).
 *
 * @mixin User
 */
class PersonResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'avatar_url' => PublicFile::url($this->avatar),
        ];
    }
}
