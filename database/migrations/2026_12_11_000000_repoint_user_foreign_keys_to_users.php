<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Di produksi, foreign key pengguna masih merujuk ke tabel lama `backupusers`
 * (sisa rename users -> backupusers). Guru yang tidak ada di backupusers jadi
 * gagal (500) saat menyimpan e-learning atau ditetapkan sebagai wali kelas.
 * Migrasi ini memindahkan semua FK tersebut ke `users`.
 *
 * Prasyarat (dicek 2026-12-11, semua 0): tidak ada baris yang users_id/user_id-nya
 * tidak ada di tabel users.
 */
class RepointUserForeignKeysToUsers extends Migration
{
    /** tabel => [kolom, nama constraint lama, nama constraint baru] */
    private const KEYS = [
        'articles' => ['users_id', 'articles_users_id_foreign', 'articles_users_id_foreign'],
        'class_rooms' => ['users_id', 'class_rooms_users_id_foreign', 'class_rooms_users_id_foreign'],
        'elearnings' => ['users_id', 'elearnings_ibfk_2', 'elearnings_users_id_foreign'],
        'kaprogli_structures' => ['user_id', 'kaprogli_structures_user_id_foreign', 'kaprogli_structures_user_id_foreign'],
        'komite_structures' => ['user_id', 'komite_structures_user_id_foreign', 'komite_structures_user_id_foreign'],
        'lsp_structures' => ['user_id', 'lsp_structures_user_id_foreign', 'lsp_structures_user_id_foreign'],
        'osis_structures' => ['user_id', 'osis_structures_user_id_foreign', 'osis_structures_user_id_foreign'],
        'sekolah_structures' => ['user_id', 'sekolah_structures_user_id_foreign', 'sekolah_structures_user_id_foreign'],
    ];

    public function up()
    {
        foreach (self::KEYS as $table => [$column, $old, $new]) {
            Schema::table($table, function (Blueprint $t) use ($column, $old, $new) {
                $t->dropForeign($old);
                $t->foreign($column, $new)->references('id')->on('users');
            });
        }
    }

    public function down()
    {
        foreach (self::KEYS as $table => [$column, $old, $new]) {
            Schema::table($table, function (Blueprint $t) use ($column, $old, $new) {
                $t->dropForeign($new);
                $t->foreign($column, $old)->references('id')->on('backupusers');
            });
        }
    }
}
