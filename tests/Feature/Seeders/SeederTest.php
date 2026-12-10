<?php

use App\Models\District;
use App\Models\Province;
use App\Models\Regency;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RegionSeeder;

it('seeds regions idempotently', function () {
    $this->seed(RegionSeeder::class);
    $this->seed(RegionSeeder::class);

    expect(Province::count())->toBe(34)
        ->and(Regency::count())->toBe(514)
        ->and(District::count())->toBe(7215)
        ->and(Regency::find('6308')->name)->toBe('KABUPATEN HULU SUNGAI UTARA');
});

it('creates no user accounts outside local', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(0)
        ->and(Province::count())->toBe(34);
});

it('creates one demo account per role in local', function () {
    app()->detectEnvironment(fn () => 'local');
    $this->seed(DatabaseSeeder::class);

    expect(User::where('email', 'admin@smkn1amuntai.test')->value('is_admin'))->toBeTrue()
        ->and(User::pluck('status', 'email')->all())->toEqualCanonicalizing([
            'admin@smkn1amuntai.test' => 'Guru', 'guru@smkn1amuntai.test' => 'Guru',
            'siswa@smkn1amuntai.test' => 'Siswa', 'tas@smkn1amuntai.test' => 'TAS', 'osis@smkn1amuntai.test' => 'OSIS',
        ]);
});
