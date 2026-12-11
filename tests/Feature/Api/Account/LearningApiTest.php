<?php

use App\Models\Competency;
use App\Models\Course;
use App\Models\Download;
use App\Models\Elearning;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

function makeElearning(Course $course, array $extra = []): Elearning
{
    return Elearning::create(array_merge([
        'judul_materi' => 'Materi Jaringan', 'courses_id' => $course->id, 'class' => 'XI',
        'competencies_id' => Competency::factory()->create()->id,
        'users_id' => User::factory()->guru()->create(['name' => 'Bu Guru'])->id,
        'document' => 'assets/elearning/materi.pdf',
    ], $extra));
}

it('rejects guests with 401', function (string $uri) {
    $this->getJson($uri)->assertUnauthorized();
})->with(['/api/v1/courses/1/elearnings', '/api/v1/downloads', '/api/v1/elearnings/1/file', '/api/v1/downloads/1/file']);

it('rejects unverified accounts with 403', function () {
    $course = Course::create(['name' => 'Jaringan', 'category' => 'Kompetensi Keahlian']);
    $u = User::factory()->siswa()->unverified()->create();

    $this->actingAs($u)->getJson("/api/v1/courses/{$course->id}/elearnings")->assertForbidden();
    $this->actingAs($u)->getJson('/api/v1/downloads')->assertForbidden();
});

it('lists the materials of a course for any verified account', function (string $state) {
    $course = Course::create(['name' => 'Jaringan Dasar', 'category' => 'Kompetensi Keahlian']);
    $e = makeElearning($course);
    makeElearning(Course::create(['name' => 'Lain', 'category' => 'Muatan Nasional']));

    $this->actingAs(User::factory()->{$state}()->create())->getJson("/api/v1/courses/{$course->id}/elearnings")
        ->assertOk()
        ->assertJsonPath('course.name', 'Jaringan Dasar')
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Materi Jaringan')
        ->assertJsonPath('data.0.teacher', 'Bu Guru')
        ->assertJsonPath('data.0.class', 'XI')
        ->assertJsonPath('data.0.competency', $e->competency->name)
        ->assertJsonPath('data.0.file_url', url("/api/v1/elearnings/{$e->id}/file"))
        ->assertJsonPath('meta.total', 1)
        ->assertJsonMissingPath('data.0.document');
})->with(['siswa', 'guru', 'tas']);

it('returns 404 for an unknown course', function () {
    $this->actingAs(User::factory()->siswa()->create())->getJson('/api/v1/courses/999/elearnings')->assertNotFound();
});

it('lists downloads newest first', function () {
    Download::create(['name' => 'Lama', 'document' => 'assets/download/a.pdf']);
    $new = Download::create(['name' => 'Baru', 'document' => 'assets/download/b.pdf']);

    $this->actingAs(User::factory()->siswa()->create())->getJson('/api/v1/downloads')
        ->assertOk()->assertJsonPath('data.0.name', 'Baru')
        ->assertJsonPath('data.0.file_url', url("/api/v1/downloads/{$new->id}/file"))
        ->assertJsonPath('meta.total', 2);
});

it('streams material and download files as attachments', function () {
    Storage::disk('public')->put('assets/elearning/materi.pdf', '%PDF-1.4 materi');
    Storage::disk('public')->put('assets/download/b.pdf', '%PDF-1.4 unduhan');
    $e = makeElearning(Course::create(['name' => 'Jaringan', 'category' => 'Kompetensi Keahlian']));
    $d = Download::create(['name' => 'Formulir PIP 2026', 'document' => 'assets/download/b.pdf']);
    $u = User::factory()->siswa()->create();

    $res = $this->actingAs($u)->get("/api/v1/elearnings/{$e->id}/file")->assertOk();
    expect($res->headers->get('Content-Disposition'))->toContain('attachment')->toContain('Materi Jaringan.pdf');
    expect($res->streamedContent())->toBe('%PDF-1.4 materi');

    $res = $this->actingAs($u)->get("/api/v1/downloads/{$d->id}/file")->assertOk();
    expect($res->headers->get('Content-Disposition'))->toContain('Formulir PIP 2026.pdf');
});

it('returns 404 when the file is missing or outside assets', function () {
    $u = User::factory()->siswa()->create();
    $missing = Download::create(['name' => 'Hilang', 'document' => 'assets/download/hilang.pdf']);
    Storage::disk('public')->put('rahasia.txt', 'x');
    $outside = Download::create(['name' => 'Luar', 'document' => '../rahasia.txt']);

    $this->actingAs($u)->getJson("/api/v1/downloads/{$missing->id}/file")->assertNotFound();
    $this->actingAs($u)->getJson("/api/v1/downloads/{$outside->id}/file")->assertNotFound();
    $this->actingAs($u)->getJson('/api/v1/downloads/999/file')->assertNotFound();
});

it('answers unverified accounts in Indonesian', function () {
    $this->actingAs(User::factory()->siswa()->unverified()->create())->getJson('/api/v1/downloads')
        ->assertForbidden()->assertJsonPath('message', 'Alamat email Anda belum diverifikasi.');
});
