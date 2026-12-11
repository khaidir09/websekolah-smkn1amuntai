<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

pest()->extend(TestCase::class)->use(RefreshDatabase::class)->in('Feature');

/** Satu rantai wilayah Hulu Sungai Utara; dump produksi tidak berisi baris wilayah. */
function seedHsuRegion(): void
{
    DB::table('provinces')->insert(['id' => '63', 'name' => 'KALIMANTAN SELATAN']);
    DB::table('regencies')->insert(['id' => '6308', 'province_id' => '63', 'name' => 'KABUPATEN HULU SUNGAI UTARA']);
    DB::table('districts')->insert(['id' => '6308010', 'regency_id' => '6308', 'name' => 'DANAU PANGGANG']);
}

// Test migrasi menjalankan DDL (auto-commit di MariaDB), jadi tidak bisa dibungkus transaksi RefreshDatabase.
// Setiap test membangun ulang DB sebelum dan sesudahnya.
pest()->extend(TestCase::class)->in('Migrations')
    ->beforeEach(fn () => test()->artisan('migrate:fresh'))
    ->afterEach(function () {
        test()->artisan('migrate:fresh');
        RefreshDatabaseState::$migrated = false;
    });
