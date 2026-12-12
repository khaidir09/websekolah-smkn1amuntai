<?php

use App\Models\User;
use App\Support\SimEmployeeDirectory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

it('lists teachers by role with only public fields', function () {
    User::factory()->guru()->create(['name' => 'Budi', 'nip' => '1987', 'status_pegawai' => 'PNS', 'phone_number' => '08123', 'address' => 'Jl. A', 'avatar' => 'assets/user/b.jpg']);
    User::factory()->tas()->create(['name' => 'Tata']);
    User::factory()->siswa()->create(['name' => 'Siti']);

    $this->getJson('/api/v1/teachers')->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonPath('meta.per_page', 10)
        ->assertExactJsonStructure(['data' => [['id', 'name', 'nip', 'status_pegawai', 'avatar_url']], 'links', 'meta'])
        ->assertJsonPath('data.0.avatar_url', url('storage/assets/user/b.jpg'));
});

it('lists staff by tas role', function () {
    User::factory()->tas()->create(['name' => 'Tata']);
    User::factory()->guru()->create();

    $this->getJson('/api/v1/staff')->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.name', 'Tata');
});

it('searches by name and treats like wildcards literally', function () {
    User::factory()->guru()->create(['name' => 'Ahmad Rifai']);
    User::factory()->guru()->create(['name' => 'Siti Aminah']);

    $this->getJson('/api/v1/teachers?search=rifai')->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.name', 'Ahmad Rifai');
    $this->getJson('/api/v1/teachers?search=%25')->assertJsonPath('meta.total', 0);
    $this->getJson('/api/v1/teachers?search=rifai')->assertJsonPath('links.first', fn ($url) => str_contains($url, 'search=rifai'));
});

it('hides soft-deleted employees', function () {
    User::factory()->guru()->create()->delete();

    $this->getJson('/api/v1/teachers')->assertJsonPath('meta.total', 0);
});

function simTeachers(array $overrides = []): array
{
    return [
        'kelompok' => 'GURU',
        'tampilkan_nip' => true,
        'total' => 3,
        'data' => [
            ['nama' => 'Siti Aminah, S.Pd', 'nip' => '1990', 'status' => 'PPPK', 'foto' => null],
            ['nama' => 'Ahmad Rifai, S.Kom', 'nip' => '1985', 'status' => 'PNS', 'foto' => 'https://sim.test/foto?id=a'],
            ['nama' => 'Budi', 'nip' => '', 'status' => '', 'foto' => 'javascript:alert(1)'],
        ],
        ...$overrides,
    ];
}

describe('teachers from SIM', function () {
    beforeEach(fn () => config(['services.sim.employee_list_url' => 'https://sim.test/api?action=daftar_gtk_publik']));

    it('lists SIM teachers sorted by name with the same shape', function () {
        Http::fake(['sim.test/*' => Http::response(simTeachers())]);
        User::factory()->guru()->create(['name' => 'Guru Lokal']);

        $this->getJson('/api/v1/teachers')->assertOk()
            ->assertJsonPath('meta.total', 3)
            ->assertExactJsonStructure(['data' => ['*' => ['id', 'name', 'nip', 'status_pegawai', 'avatar_url']], 'links', 'meta'])
            ->assertJsonPath('data.0', ['id' => 1, 'name' => 'Ahmad Rifai, S.Kom', 'nip' => '1985', 'status_pegawai' => 'PNS', 'avatar_url' => 'https://sim.test/foto?id=a'])
            ->assertJsonPath('data.1', ['id' => 2, 'name' => 'Budi', 'nip' => null, 'status_pegawai' => null, 'avatar_url' => null]);

        Http::assertSent(fn ($r) => str_contains($r->url(), 'kelompok=GURU'));
    });

    it('searches and paginates SIM teachers', function () {
        Http::fake(['sim.test/*' => Http::response(simTeachers())]);

        $this->getJson('/api/v1/teachers?search=RIFAI')->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.name', 'Ahmad Rifai, S.Kom')
            ->assertJsonPath('links.first', fn ($url) => str_contains($url, 'search=RIFAI'));
        $this->getJson('/api/v1/teachers?search=%25')->assertJsonPath('meta.total', 0);
        $this->getJson('/api/v1/teachers?per_page=2&page=2')->assertJsonPath('meta.current_page', 2)->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Siti Aminah, S.Pd');
        Http::assertSentCount(1);
    });

    it('hides NIP when SIM says so', function () {
        Http::fake(['sim.test/*' => Http::response(simTeachers(['tampilkan_nip' => false]))]);

        $this->getJson('/api/v1/teachers')->assertJsonPath('data.0.nip', null);
    });

    it('keeps the last good list, then falls back to local accounts', function () {
        Http::fake(['sim.test/*' => Http::sequence()->push(simTeachers())->push('error', 500)]);
        User::factory()->guru()->create(['name' => 'Guru Lokal']);

        $this->getJson('/api/v1/teachers')->assertJsonPath('meta.total', 3);
        SimEmployeeDirectory::forget();
        $this->getJson('/api/v1/teachers')->assertJsonPath('meta.total', 3);

        Cache::flush();
        Http::fake(['sim.test/*' => Http::response(['kelompok' => 'TAS', 'data' => []])]);
        $this->getJson('/api/v1/teachers')->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.name', 'Guru Lokal');
    });
});

it('lists staff from SIM with the TAS group', function () {
    config(['services.sim.employee_list_url' => 'https://sim.test/api?action=daftar_gtk_publik']);
    Http::fake(['sim.test/*' => Http::response(['kelompok' => 'TAS', 'data' => [['nama' => 'Hendriadi, S.Sos', 'nip' => '1983', 'status' => 'PNS', 'foto' => null]]])]);
    User::factory()->tas()->create(['name' => 'TAS Lokal']);

    $this->getJson('/api/v1/staff')->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.name', 'Hendriadi, S.Sos');
    Http::assertSent(fn ($r) => str_contains($r->url(), 'kelompok=TAS'));
});
