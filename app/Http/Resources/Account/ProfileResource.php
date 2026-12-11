<?php

namespace App\Http\Resources\Account;

use App\Http\Resources\MeResource;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Data akun milik sendiri untuk halaman akun siswa/TAS. Data induk (nama, NISN, NIP, kelas) hanya dibaca;
 * sumbernya sistem data sekolah.
 *
 * @mixin User
 */
class ProfileResource extends MeResource
{
    public function toArray(Request $request): array
    {
        $class = $this->classroom;

        return [
            ...parent::toArray($request),
            'nisn' => $this->nisn,
            'nip' => $this->nip,
            'class_room' => $class ? [
                'id' => $class->id,
                'name' => $class->name,
                'competency' => $class->competency?->name,
                // Wali kelas dibaca dari class_rooms.users_id seperti halaman lama (sumber kebenaran belum diputuskan).
                'homeroom_teacher' => $class->user?->name,
            ] : null,
        ];
    }
}
