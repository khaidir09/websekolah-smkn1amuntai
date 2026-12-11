<?php

namespace App\Auth;

use App\Enums\Role;
use App\Models\User;

/** Satu-satunya tempat yang membaca `is_admin` dan `status` lama untuk menurunkan peran. */
class LegacyRoleMapper
{
    /** @return list<Role> */
    public static function rolesFor(User $user): array
    {
        $roles = [];
        $status = strtolower(trim((string) $user->status));

        if ($user->is_admin) {
            $roles[] = Role::Admin;
        }

        match ($status) {
            'guru' => array_push($roles, Role::Guru, ...($user->class_rooms_id !== null ? [Role::WaliKelas] : [])),
            'tas' => $roles[] = Role::Tas,
            'osis' => $roles[] = Role::Osis,
            'siswa' => $roles[] = Role::Siswa,
            default => null,
        };

        return $roles;
    }
}
