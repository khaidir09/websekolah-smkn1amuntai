<?php

use App\Models\User;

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
