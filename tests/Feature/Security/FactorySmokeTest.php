<?php

use App\Models\ClassRoom;
use App\Models\Competency;
use App\Models\Information;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('persists role states', function () {
    $k = ClassRoom::factory()->create()->id;

    expect(User::factory()->admin()->create()->fresh()->is_admin)->toBeTrue()
        ->and(User::factory()->osis()->create()->fresh()->status)->toBe('OSIS')
        ->and(User::factory()->tas()->create()->fresh()->status)->toBe('TAS');

    $guru = User::factory()->guru($k)->create()->fresh();
    expect($guru->status)->toBe('Guru')
        ->and($guru->class_rooms_id)->toEqual($k)
        ->and($guru->is_admin)->toBeFalse();

    $siswa = User::factory()->siswa($k)->create()->fresh();
    expect($siswa->status)->toBe('Siswa')
        ->and($siswa->class_rooms_id)->toEqual($k);

    expect(User::factory()->unverified()->create()->email_verified_at)->toBeNull();
});

it('hashes the default factory password', function () {
    expect(Hash::check('password', User::factory()->create()->password))->toBeTrue();
});

it('builds content factories with derived slugs', function () {
    expect(Competency::factory()->create()->name)->not->toBeEmpty()
        ->and(News::factory()->create(['title' => 'Hari Guru'])->slug)->toBe('hari-guru')
        ->and(Information::factory()->create(['title' => 'Libur Semester'])->slug)->toBe('libur-semester');
});
