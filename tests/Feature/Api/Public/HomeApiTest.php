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

const SIM_GTK = [
    'total' => 12,
    'diperbarui' => '2026-12-12T12:05:15+08:00',
    'kelompok' => [
        ['kelompok' => 'GURU', 'label' => 'Guru', 'total' => 9, 'status' => [
            ['kode' => 'PNS', 'label' => 'PNS', 'total' => 7], ['kode' => 'PPPK', 'label' => 'PPPK', 'total' => 2],
            ['kode' => 'KONTRAK_PROVINSI', 'label' => 'Kontrak Provinsi', 'total' => 0], ['kode' => 'HONOR_SEKOLAH', 'label' => 'Honor Sekolah', 'total' => 0],
        ]],
        ['kelompok' => 'TAS', 'label' => 'TAS', 'total' => 3, 'status' => [['kode' => 'PNS', 'label' => 'PNS', 'total' => 3]]],
    ],
];

beforeEach(function () {
    config([
        'services.sim.student_stats_url' => 'https://sim.test/stats',
        'services.sim.employee_stats_url' => 'https://sim.test/gtk',
    ]);
});

function fakeSim(): void
{
    Http::fake(['sim.test/stats' => Http::response(SIM_STATS), 'sim.test/gtk' => Http::response(SIM_GTK)]);
}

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
    fakeSim();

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
        ->assertJsonPath('data.employees.guru.total', 9)
        ->assertJsonPath('data.employees.guru.by_status', ['PNS' => 7, 'PPPK' => 2, 'Kontrak Provinsi' => 0, 'Honor Sekolah' => 0])
        ->assertJsonPath('data.employees.tas', ['total' => 3, 'by_status' => ['PNS' => 3]])
        ->assertJsonMissingPath('data.news.0.description');
});

it('runs at most 6 queries on a cold cache', function () {
    seedHome();
    fakeSim();
    EmployeeStats::forget();
    StudentStats::forget();

    DB::enableQueryLog();
    $this->getJson('/api/v1/home')->assertOk();
    expect(DB::getQueryLog())->toHaveCount(6);
});

it('caches the SIM statistics', function () {
    fakeSim();

    $this->getJson('/api/v1/home')->assertJsonPath('data.students.total', 30)->assertJsonPath('data.employees.guru.total', 9);
    $this->getJson('/api/v1/home')->assertJsonPath('data.students.total', 30)->assertJsonPath('data.employees.guru.total', 9);
    Http::assertSentCount(2);
});

it('keeps the last good SIM statistics when the API fails', function () {
    Http::fake([
        'sim.test/stats' => Http::sequence()->push(SIM_STATS)->push('error', 500),
        'sim.test/gtk' => Http::sequence()->push(SIM_GTK)->push('error', 500),
    ]);

    $this->getJson('/api/v1/home')->assertJsonPath('data.students.total', 30)->assertJsonPath('data.employees.guru.total', 9);
    StudentStats::forget();
    EmployeeStats::forget();
    $this->getJson('/api/v1/home')->assertJsonPath('data.students.total', 30)->assertJsonPath('data.employees.guru.total', 9);
    Http::assertSentCount(4);
});

it('falls back to local data when SIM never answered', function () {
    seedHome();
    Http::fake(['sim.test/*' => Http::response('error', 500)]);

    $this->getJson('/api/v1/home')->assertOk()
        ->assertJsonPath('data.students.total', 180)
        ->assertJsonPath('data.students.updated_at', null)
        ->assertJsonPath('data.students.grades.0.majors.0', ['label' => 'DKV', 'total' => 10])
        ->assertJsonPath('data.employees.guru.total', 4)
        ->assertJsonPath('data.employees.guru.by_status', ['PNS' => 2, 'PPPK' => 1, 'Kontrak Provinsi' => 0, 'Honor Sekolah' => 0, 'Lainnya' => 1])
        ->assertJsonPath('data.employees.tas.total', 1)
        ->assertJsonPath('data.employees.tas.by_status.Honor Sekolah', 1);
});

it('ignores an unknown GTK response shape', function () {
    seedHome();
    Http::fake(['sim.test/stats' => Http::response(SIM_STATS), 'sim.test/gtk' => Http::response(['kelompok' => [['kelompok' => 'GURU', 'total' => 1]]])]);

    $this->getJson('/api/v1/home')->assertJsonPath('data.employees.guru.total', 4);
});

it('serves an empty home without errors', function () {
    Http::fake(['sim.test/*' => Http::response('error', 500)]);
    $this->getJson('/api/v1/home')->assertOk()
        ->assertJsonPath('data.students', null)
        ->assertJsonPath('data.employees.guru.total', 0);
});
