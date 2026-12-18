<?php

use App\Models\Achievement;
use App\Models\Banner;
use App\Models\Competency;
use App\Models\CompetencyGallery;
use App\Models\Extracurricular;
use App\Models\Information;
use App\Models\News;
use App\Models\TotalStudent;
use App\Models\User;
use App\Support\EmployeeStats;
use App\Support\StudentStats;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

const SIM_STATS = [
    'total' => 30,
    'diperbarui' => '2026-12-12T11:36:52+08:00',
    'tingkat' => [
        ['tingkat' => 'X', 'total' => 20, 'jurusan' => [['kode' => 'TF', 'total' => 12], ['kode' => 'DKV', 'total' => 8]]],
        ['tingkat' => 'XI', 'total' => 10, 'jurusan' => [['kode' => 'MP', 'total' => 10]]],
    ],
];

beforeEach(function () {
    config(['services.sim.student_stats_url' => 'https://sim.test/stats']);
});

function seedHome(): void
{
    Banner::create(['title' => 'PPDB', 'photo' => 'assets/banner/a.jpg', 'url' => 'https://ppdb.test']);
    foreach (['Multimedia', 'Akuntansi'] as $name) {
        $c = Competency::factory()->create(['name' => $name]);
        CompetencyGallery::create(['competencies_id' => $c->id, 'photos' => "assets/competency/{$c->id}-1.jpg"]);
        CompetencyGallery::create(['competencies_id' => $c->id, 'photos' => "assets/competency/{$c->id}-2.jpg"]);
    }
    Extracurricular::create(['name' => 'Pramuka', 'mentor' => 'Pak Budi', 'photo' => 'assets/ekstrakurikuler/a.jpg', 'phone' => '0812']);
    Information::factory()->count(9)->create();
    News::factory()->count(5)->create();
    foreach (range(1, 6) as $i) {
        Achievement::create(['name' => "Juara {$i}", 'tingkat' => 'Provinsi', 'year' => '2026', 'photo' => 'assets/prestasi/a.jpg']);
    }
    TotalStudent::create(array_fill_keys((new TotalStudent)->getFillable(), '10'));

    User::factory()->guru()->count(2)->create(['status_pegawai' => 'PNS']);
    User::factory()->guru()->create(['status_pegawai' => 'PPPK']);
    User::factory()->guru()->create(['status_pegawai' => null]);
    User::factory()->tas()->create(['status_pegawai' => 'Honor Sekolah']);
    User::factory()->siswa()->create(['status_pegawai' => 'PNS']);
    User::factory()->guru()->create(['status_pegawai' => 'PNS'])->delete();
}

it('returns every home section with limits', function () {
    seedHome();
    Http::fake(['sim.test/*' => Http::response(SIM_STATS)]);

    $this->getJson('/api/v1/home')->assertOk()
        ->assertJsonCount(1, 'data.banners')
        ->assertJsonCount(2, 'data.competencies')
        ->assertJsonCount(1, 'data.extracurriculars')
        ->assertJsonCount(7, 'data.informations')
        ->assertJsonCount(3, 'data.news')
        ->assertJsonCount(5, 'data.achievements')
        ->assertJsonPath('data.competencies.0.cover_photo_url', fn ($url) => str_ends_with($url, '-1.jpg'))
        ->assertJsonPath('data.students.total', 30)
        ->assertJsonPath('data.students.updated_at', '2026-12-12T11:36:52+08:00')
        ->assertJsonPath('data.students.grades.0', ['grade' => 'X', 'total' => 20, 'majors' => [['label' => 'Tek. Farmasi', 'total' => 12], ['label' => 'DKV', 'total' => 8]]])
        ->assertJsonPath('data.students.grades.1.majors.0.label', 'Manajemen Perkantoran')
        ->assertJsonPath('data.employees.guru.total', 4)
        ->assertJsonPath('data.employees.guru.by_status', ['PNS' => 2, 'PPPK' => 1, 'Kontrak Provinsi' => 0, 'Honor Sekolah' => 0, 'Lainnya' => 1])
        ->assertJsonPath('data.employees.tas.total', 1)
        ->assertJsonPath('data.employees.tas.by_status.Honor Sekolah', 1)
        ->assertJsonMissingPath('data.news.0.description');
});

it('runs at most 7 queries on a cold cache', function () {
    seedHome();
    Http::fake(['sim.test/*' => Http::response(SIM_STATS)]);
    EmployeeStats::forget();
    StudentStats::forget();

    DB::enableQueryLog();
    $this->getJson('/api/v1/home')->assertOk();
    expect(DB::getQueryLog())->toHaveCount(7);
});

it('caches the SIM statistics', function () {
    Http::fake(['sim.test/*' => Http::response(SIM_STATS)]);

    $this->getJson('/api/v1/home')->assertJsonPath('data.students.total', 30);
    $this->getJson('/api/v1/home')->assertJsonPath('data.students.total', 30);
    Http::assertSentCount(1);
});

it('keeps the last good SIM statistics when the API fails', function () {
    Http::fakeSequence('sim.test/*')->push(SIM_STATS)->push('error', 500);

    $this->getJson('/api/v1/home')->assertJsonPath('data.students.total', 30);
    StudentStats::forget();
    $this->getJson('/api/v1/home')->assertJsonPath('data.students.total', 30);
    Http::assertSentCount(2);
});

it('falls back to the manual statistics when SIM never answered', function () {
    seedHome();
    Http::fake(['sim.test/*' => Http::response('error', 500)]);

    $this->getJson('/api/v1/home')->assertOk()
        ->assertJsonPath('data.students.total', 180)
        ->assertJsonPath('data.students.updated_at', null)
        ->assertJsonPath('data.students.grades.0.majors.0', ['label' => 'DKV', 'total' => 10]);
});

it('serves an empty home without errors', function () {
    Http::fake(['sim.test/*' => Http::response('error', 500)]);
    $this->getJson('/api/v1/home')->assertOk()
        ->assertJsonPath('data.students', null)
        ->assertJsonPath('data.employees.guru.total', 0);
});
