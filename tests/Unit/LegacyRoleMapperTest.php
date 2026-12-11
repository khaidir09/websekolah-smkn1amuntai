<?php

use App\Auth\LegacyRoleMapper;
use App\Enums\Role;
use App\Models\User;

it('maps legacy columns to roles', function (?string $status, bool $isAdmin, ?int $classRoom, array $expected) {
    $user = (new User)->forceFill(['status' => $status, 'is_admin' => $isAdmin, 'class_rooms_id' => $classRoom]);
    expect(array_map(fn (Role $r) => $r->value, LegacyRoleMapper::rolesFor($user)))->toEqualCanonicalizing($expected);
})->with([
    'admin murni' => ['Admin', true, null, ['admin']],
    'guru admin' => ['Guru', true, null, ['admin', 'guru']],
    'guru' => ['Guru', false, null, ['guru']],
    'wali kelas' => ['Guru', false, 7, ['guru', 'wali_kelas']],
    'tas' => ['TAS', false, null, ['tas']],
    'osis' => ['OSIS', false, null, ['osis']],
    'siswa ber-kelas' => ['Siswa', false, 7, ['siswa']],
    'status null' => [null, false, null, []],
    'status Admin tanpa is_admin' => ['Admin', false, null, []],
    'huruf kecil/spasi' => [' guru ', false, null, ['guru']],
    'TAS kecil' => ['tas', false, null, ['tas']],
]);
