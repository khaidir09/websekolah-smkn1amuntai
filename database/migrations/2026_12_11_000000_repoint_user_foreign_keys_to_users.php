<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Di produksi, foreign key pengguna masih merujuk ke tabel lama `backupusers`
 * (sisa rename users -> backupusers). Guru yang tidak ada di backupusers jadi
 * gagal (500) saat menyimpan e-learning atau ditetapkan sebagai wali kelas.
 * Migrasi ini memindahkan semua FK tersebut ke `users`.
 *
 * Aman dijalankan ulang: DDL MariaDB tidak transaksional, jadi
 * - semua baris dicek lebih dulu; kalau ada user_id yang tidak ada di tabel tujuan,
 *   migrasi berhenti sebelum mengubah skema apa pun;
 * - tabel yang FK-nya sudah menunjuk ke tujuan dilewati, dan constraint lama dihapus
 *   berdasarkan nama yang benar-benar ada (bisa juga sudah tidak ada).
 */
return new class extends Migration
{
    /** tabel => [kolom, nama constraint untuk backupusers, nama constraint untuk users] */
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

    public function up(): void
    {
        $this->repoint('users', 2);
    }

    public function down(): void
    {
        $this->repoint('backupusers', 1);
    }

    /** @param  int  $nameIndex  indeks nama constraint di KEYS untuk tabel tujuan */
    private function repoint(string $target, int $nameIndex): void
    {
        $this->assertNoOrphans($target);

        foreach (self::KEYS as $table => $key) {
            $column = $key[0];
            $current = $this->foreignKeysOn($table, $column);

            if (array_values($current) === [$target]) {
                continue;
            }

            Schema::table($table, function (Blueprint $t) use ($current, $column, $target, $key, $nameIndex) {
                foreach (array_keys($current) as $name) {
                    $t->dropForeign($name);
                }
                $t->foreign($column, $key[$nameIndex])->references('id')->on($target);
            });
        }
    }

    private function assertNoOrphans(string $target): void
    {
        $orphans = [];

        foreach (self::KEYS as $table => [$column]) {
            $count = DB::table($table)
                ->whereNotNull($column)
                ->whereNotIn($column, DB::table($target)->select('id'))
                ->count();

            if ($count > 0) {
                $orphans[] = "{$table}.{$column} ({$count} baris)";
            }
        }

        if ($orphans !== []) {
            throw new RuntimeException("Skema tidak diubah: id pengguna tidak ditemukan di {$target} untuk ".implode(', ', $orphans));
        }
    }

    /** @return array<string, string> nama constraint => tabel rujukan */
    private function foreignKeysOn(string $table, string $column): array
    {
        return collect(DB::select(
            'SELECT CONSTRAINT_NAME AS n, REFERENCED_TABLE_NAME AS r FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL',
            [$table, $column]
        ))->pluck('r', 'n')->all();
    }
};
