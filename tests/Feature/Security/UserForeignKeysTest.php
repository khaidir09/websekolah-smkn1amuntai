<?php

use Illuminate\Support\Facades\DB;

/** Semua foreign key ke pengguna harus merujuk ke users, bukan tabel lama backupusers. */
function foreignKeysTo(string $table): array
{
    return array_map(fn ($r) => "{$r->t}.{$r->c}", DB::select(
        'SELECT TABLE_NAME AS t, COLUMN_NAME AS c FROM information_schema.KEY_COLUMN_USAGE
         WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME = ? ORDER BY t, c', [$table]
    ));
}

it('has no foreign key referencing backupusers', function () {
    expect(foreignKeysTo('backupusers'))->toBe([]);
});

it('points user columns at users', function () {
    expect(foreignKeysTo('users'))->toBe([
        'articles.users_id', 'class_rooms.users_id', 'elearnings.users_id',
        'kaprogli_structures.user_id', 'komite_structures.user_id', 'lsp_structures.user_id',
        'osis_structures.user_id', 'sekolah_structures.user_id',
    ]);
});
