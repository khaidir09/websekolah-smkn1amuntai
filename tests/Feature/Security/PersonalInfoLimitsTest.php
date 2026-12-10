<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Batas validasi harus mengikuti kolom produksi agar input panjang jadi pesan error, bukan 500. */
class PersonalInfoLimitsTest extends TestCase
{
    use RefreshDatabase;

    public function varchar20Fields()
    {
        return [['religion'], ['kip_owner'], ['father_education'], ['father_job'], ['father_phone_number'],
            ['mother_education'], ['mother_job'], ['mother_phone_number'], ['genders'], ['postal_code'],
            ['original_postal_code']];
    }

    /** @dataProvider varchar20Fields */
    public function test_too_long_value_is_validation_error($field)
    {
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->post(route('siswa-informasi-pribadi-update', $siswa->id), [$field => str_repeat('a', 21)])
            ->assertSessionHasErrors($field);
    }

    public function test_parent_birth_dates_must_be_dates()
    {
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->post(route('siswa-informasi-pribadi-update', $siswa->id), [
            'father_birth_date' => 'bukan tanggal',
            'mother_birth_date' => 'bukan tanggal',
        ])->assertSessionHasErrors(['father_birth_date', 'mother_birth_date']);
    }

    public function test_valid_personal_info_is_saved()
    {
        $siswa = User::factory()->siswa()->create();

        $this->actingAs($siswa)->post(route('siswa-informasi-pribadi-update', $siswa->id), [
            'religion' => 'Islam',
            'father_birth_date' => '1975-03-01',
            'address' => str_repeat('Jl. Panjang ', 40),
        ])->assertSessionHasNoErrors();

        $this->assertSame('1975-03-01', $siswa->fresh()->father_birth_date);
    }
}
