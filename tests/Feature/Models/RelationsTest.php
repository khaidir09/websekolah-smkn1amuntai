<?php

use App\Models\ClassRoom;
use App\Models\Competency;
use App\Models\Course;
use App\Models\Elearning;
use App\Models\Organization;
use App\Models\User;

it('resolves int region ids on users to char region rows', function () {
    seedHsuRegion();
    $u = User::factory()->create([
        'origin_provinces_id' => 63, 'origin_regencies_id' => 6308, 'origin_districts_id' => 6308010,
        'now_districts_id' => 6308010, 'parent_districts_id' => 6308010,
    ]);

    expect($u->originProvince->name)->toBe('KALIMANTAN SELATAN')
        ->and($u->originRegency->name)->toBe('KABUPATEN HULU SUNGAI UTARA')
        ->and($u->originDistrict->name)->toBe('DANAU PANGGANG')
        ->and($u->nowDistrict->id)->toBe('6308010')
        ->and($u->parentDistrict->regency->province->id)->toBe('63');
    expect(User::with('originDistrict')->find($u->id)->originDistrict?->name)->toBe('DANAU PANGGANG');
});

it('fixes legacy inverted relations', function () {
    $guru = User::factory()->create(['status' => 'Guru']);
    $competency = Competency::create(['name' => 'TKJ', 'muatan' => '-', 'prospek' => '-']);
    $course = Course::create(['name' => 'Jaringan Dasar', 'category' => 'Kejuruan']);
    $elearning = Elearning::create([
        'judul_materi' => 'Topologi', 'courses_id' => $course->id, 'class' => 'X',
        'users_id' => $guru->id, 'competencies_id' => $competency->id, 'document' => 'a.pdf',
    ]);
    $org = Organization::create(['jabatan' => 'Kepala Sekolah', 'users_id' => $guru->id]);
    $kelas = ClassRoom::create(['name' => 'X TKJ 1', 'users_id' => $guru->id, 'competencies_id' => $competency->id]);

    expect($course->elearnings->pluck('id')->all())->toBe([$elearning->id])
        ->and($elearning->user->is($guru))->toBeTrue()
        ->and($org->user->is($guru))->toBeTrue()
        ->and($kelas->user->is($guru))->toBeTrue()
        ->and($elearning->course->is($course))->toBeTrue()
        ->and($competency->teachers()->count())->toBe(0);
});
