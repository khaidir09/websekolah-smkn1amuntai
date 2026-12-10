<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Semua foreign key ke pengguna harus merujuk ke users, bukan tabel lama backupusers. */
class UserForeignKeysTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_foreign_key_references_backupusers()
    {
        $toBackup = DB::select(
            'SELECT TABLE_NAME AS t, COLUMN_NAME AS c FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME = ?', ['backupusers']
        );

        $this->assertSame([], array_map(function ($r) { return "{$r->t}.{$r->c}"; }, $toBackup));
    }

    public function test_user_columns_reference_users()
    {
        $expected = [
            'articles.users_id', 'class_rooms.users_id', 'elearnings.users_id',
            'kaprogli_structures.user_id', 'komite_structures.user_id', 'lsp_structures.user_id',
            'osis_structures.user_id', 'sekolah_structures.user_id',
        ];

        $actual = array_map(function ($r) { return "{$r->t}.{$r->c}"; }, DB::select(
            'SELECT TABLE_NAME AS t, COLUMN_NAME AS c FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME = ? ORDER BY t, c', ['users']
        ));

        $this->assertSame($expected, $actual);
    }
}
