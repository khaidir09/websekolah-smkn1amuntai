<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Provinsi, kabupaten/kota, dan kecamatan dengan kode BPS dari database/data/regions.
 * Hanya menyisipkan kode yang belum ada, sehingga aman dijalankan berulang. Tabel wilayah di produksi
 * tidak punya primary key (hanya index biasa pada `id`), jadi upsert tidak bisa dipakai.
 * Desa tidak di-seed karena tidak dipakai.
 */
class RegionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['provinces', 'regencies', 'districts'] as $table) {
            $existing = DB::table($table)->pluck('id')->flip();
            $missing = array_filter(
                $this->readCsv(database_path("data/regions/{$table}.csv")),
                fn (array $row) => ! $existing->has($row['id']),
            );

            foreach (array_chunk($missing, 1000) as $chunk) {
                DB::table($table)->insert($chunk);
            }
        }
    }

    /** @return list<array<string, string>> */
    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');
        $header = array_map('trim', fgetcsv($handle, escape: ''));
        $rows = [];

        while (($line = fgetcsv($handle, escape: '')) !== false) {
            if ($line === [null]) {
                continue;
            }
            $rows[] = array_combine($header, array_map('trim', $line));
        }

        fclose($handle);

        return $rows;
    }
}
