<?php

namespace App\Http\Resources\Public;

use App\Models\User;
use App\Support\PublicFile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Guru/TAS di halaman publik. Alamat dan nomor HP sengaja tidak dikirim (data pribadi).
 *
 * @mixin User
 */
class EmployeeResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'nip' => $this->nip,
            'status_pegawai' => $this->status_pegawai,
            'avatar_url' => PublicFile::url($this->avatar),
        ];
    }
}
