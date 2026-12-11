<?php

namespace App\Enums;

use Spatie\Permission\Models\Role as RoleModel;

enum Role: string
{
    case Admin = 'admin';
    case Osis = 'osis';
    case Guru = 'guru';
    case WaliKelas = 'wali_kelas';
    case Tas = 'tas';
    case Siswa = 'siswa';

    /** Pastikan semua peran ada di tabel `roles` (guard web). */
    public static function ensureExist(): void
    {
        foreach (self::cases() as $role) {
            RoleModel::findOrCreate($role->value, 'web');
        }
    }
}
