<?php

use App\Models\User;

it('shows the personal info of a verified student with region names', function () {
    seedHsuRegion();
    $u = User::factory()->siswa()->create([
        'nisn' => '0012345678', 'nik' => '6308000000000001', 'genders' => 'Laki-laki', 'religion' => 'Islam',
        'birth_place' => 'Amuntai', 'birth_date' => '2008-05-17', 'kip_owner' => 'Tidak',
        'original_address' => 'Jl. Asal', 'origin_provinces_id' => 63, 'origin_regencies_id' => 6308, 'origin_districts_id' => 6308010,
        'father_name' => 'Ayah', 'mother_name' => 'Ibu', 'now_districts_id' => 9999999,
    ]);

    $this->actingAs($u)->getJson('/api/v1/me/personal-info')
        ->assertOk()
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertJsonPath('data.student.nisn', '0012345678')
        ->assertJsonPath('data.student.birth_date', '2008-05-17')
        ->assertJsonPath('data.origin_address.province', 'KALIMANTAN SELATAN')
        ->assertJsonPath('data.origin_address.regency', 'KABUPATEN HULU SUNGAI UTARA')
        ->assertJsonPath('data.origin_address.district', 'DANAU PANGGANG')
        ->assertJsonPath('data.current_address.district', null)
        ->assertJsonPath('data.father.name', 'Ayah')
        ->assertJsonPath('data.mother.name', 'Ibu')
        ->assertJsonPath('data.editable', false);
});

it('forbids personal info for non-students', function (string $state) {
    $this->actingAs(User::factory()->{$state}()->create())->getJson('/api/v1/me/personal-info')->assertForbidden();
})->with(['tas', 'guru', 'admin', 'osis']);

it('requires a verified email for personal info', function () {
    $this->actingAs(User::factory()->siswa()->unverified()->create())->getJson('/api/v1/me/personal-info')->assertForbidden();
});

it('has no endpoint to update personal info', function () {
    $this->actingAs(User::factory()->siswa()->create())->putJson('/api/v1/me/personal-info', ['nik' => '1'])
        ->assertStatus(405);
});
