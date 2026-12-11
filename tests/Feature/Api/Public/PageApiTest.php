<?php

use App\Models\History;
use App\Models\Organization;
use App\Models\Rule;
use App\Models\Speech;
use App\Models\User;
use App\Models\Vision;
use Illuminate\Support\Facades\DB;

it('returns null data when single-content pages are still empty', function (string $page) {
    $this->getJson("/api/v1/pages/{$page}")->assertOk()->assertExactJson(['data' => null]);
})->with(['sambutan', 'visi-misi', 'tata-tertib']);

it('returns sambutan with cleaned html and photo', function () {
    $speech = Speech::create(['sambutan' => '<p>Selamat datang</p>', 'photo' => 'assets/about/kepsek.jpg']);
    DB::table('speeches')->where('id', $speech->id)->update(['sambutan' => '<p>Selamat datang</p><script>x</script>']);

    $this->getJson('/api/v1/pages/sambutan')->assertOk()
        ->assertJsonPath('data.sambutan', '<p>Selamat datang</p>')
        ->assertJsonPath('data.photo_url', url('storage/assets/about/kepsek.jpg'));
});

it('returns visi misi and tata tertib', function () {
    Vision::create(['visi' => 'Unggul', 'misi' => '<p>Misi</p>', 'tujuan' => '<p>Tujuan</p>', 'sasaran' => '<p>Sasaran</p>']);
    Rule::create(['document' => 'assets/about/tatib.pdf']);

    $this->getJson('/api/v1/pages/visi-misi')->assertOk()->assertJsonPath('data.visi', 'Unggul')->assertJsonPath('data.misi', '<p>Misi</p>');
    $this->getJson('/api/v1/pages/tata-tertib')->assertOk()->assertJsonPath('data.document_url', url('storage/assets/about/tatib.pdf'));
});

it('returns sejarah ordered by year', function () {
    History::create(['year' => '2000', 'description' => '<p>B</p>']);
    History::create(['year' => '1965', 'description' => '<p>A</p>']);

    $this->getJson('/api/v1/pages/sejarah')->assertOk()
        ->assertJsonPath('data.0.year', '1965')
        ->assertJsonPath('data.1.year', '2000');
});

it('returns struktur with only public person fields', function () {
    $user = User::factory()->guru()->create(['phone_number' => '08123', 'address' => 'Jl. A']);
    Organization::create(['jabatan' => 'Kepala Sekolah', 'users_id' => $user->id]);

    $this->getJson('/api/v1/pages/struktur')->assertOk()
        ->assertExactJsonStructure(['data' => [['id', 'jabatan', 'person' => ['id', 'name', 'avatar_url']]]])
        ->assertJsonPath('data.0.person.name', $user->name);
});

it('does not serve the static pages that moved to the frontend', function (string $page) {
    $this->getJson("/api/v1/pages/{$page}")->assertNotFound();
})->with(['lambang', 'kalender', 'akreditasi']);
