<?php

use Illuminate\Support\Facades\DB;

it('lists provinces, regencies and districts', function () {
    seedHsuRegion();

    $this->getJson('/api/v1/regions/provinces')->assertOk()->assertExactJson(['data' => [['id' => '63', 'name' => 'KALIMANTAN SELATAN']]]);
    $this->getJson('/api/v1/regions/provinces/63/regencies')->assertOk()->assertJsonPath('data.0.id', '6308');
    $this->getJson('/api/v1/regions/regencies/6308/districts')->assertOk()->assertJsonPath('data.0.name', 'DANAU PANGGANG');
});

it('collapses duplicate rows from tables without a primary key', function () {
    seedHsuRegion();
    DB::table('regencies')->insert(['id' => '6308', 'province_id' => '63', 'name' => 'KABUPATEN HULU SUNGAI UTARA']);

    $this->getJson('/api/v1/regions/provinces/63/regencies')->assertJsonCount(1, 'data');
});

it('returns empty lists for unknown parents and 404 for malformed ids', function () {
    $this->getJson('/api/v1/regions/provinces/99/regencies')->assertOk()->assertExactJson(['data' => []]);
    $this->getJson('/api/v1/regions/provinces/6a/regencies')->assertNotFound();
    $this->getJson("/api/v1/regions/regencies/63'--/districts")->assertNotFound();
});
