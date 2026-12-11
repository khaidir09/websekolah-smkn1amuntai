<?php

namespace App\Http\Resources\Public;

use App\Models\FacilityGallery;
use App\Support\PublicFile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Foto galeri sarana atau program keahlian. Kolomnya sama di kedua model,
 * jadi FacilityGallery cukup sebagai tipe untuk dokumentasi.
 *
 * @mixin FacilityGallery
 */
class GalleryPhotoResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'photo_url' => PublicFile::url($this->photos),
        ];
    }
}
