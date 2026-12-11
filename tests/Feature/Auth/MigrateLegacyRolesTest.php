<?php

use App\Enums\Role;
use App\Models\ClassRoom;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/** Distribusi produksi (status, is_admin, jumlah) disisipkan langsung tanpa peran. */
function seedProductionDistribution(): void
{
    $n = 0;
    $teacherIds = [];

    foreach ([[null, 0, 1], ['Admin', 1, 3], ['Guru', 0, 66], ['Guru', 1, 1], ['OSIS', 0, 1], ['Siswa', 0, 1], ['TAS', 0, 19]] as [$status, $isAdmin, $count]) {
        for ($i = 0; $i < $count; $i++) {
            $n++;
            $id = DB::table('users')->insertGetId([
                'name' => "User $n",
                'email' => "user$n@example.test",
                'password' => 'x',
                'status' => $status,
                'is_admin' => $isAdmin,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            if ($status === 'Guru' && ! $isAdmin && $i < 5) {
                $teacherIds[] = $id;
            }
        }
    }

    // Wali kelas: 5 guru non-admin; `users_id` kelas memakai guru yang sama (tanpa user tambahan).
    foreach ($teacherIds as $teacherId) {
        DB::table('users')->where('id', $teacherId)->update(['class_rooms_id' => ClassRoom::factory()->create(['users_id' => $teacherId])->id]);
    }
}

function roleCounts(): array
{
    return DB::table('model_has_roles')->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
        ->groupBy('roles.name')->orderBy('roles.name')->selectRaw('roles.name, count(*) as total')
        ->pluck('total', 'name')->map(fn ($v) => (int) $v)->all();
}

it('assigns roles matching the legacy distribution', function () {
    seedProductionDistribution();
    $this->artisan('roles:migrate-legacy')->assertSuccessful()
        ->expectsOutputToContain('Tanpa peran: 1');

    expect(roleCounts())->toBe(['admin' => 4, 'guru' => 67, 'osis' => 1, 'siswa' => 1, 'tas' => 19, 'wali_kelas' => 5]);
});

it('is idempotent and keeps manually added roles', function () {
    seedProductionDistribution();
    $this->artisan('roles:migrate-legacy');
    $tas = User::where('status', 'TAS')->first();
    $tas->assignRole(Role::Osis);

    $this->artisan('roles:migrate-legacy')->assertSuccessful();

    expect(DB::table('model_has_roles')->count())->toBe(4 + 67 + 1 + 1 + 19 + 5 + 1)
        ->and($tas->fresh()->hasRole(Role::Osis))->toBeTrue();
});

it('changes nothing on dry run', function () {
    seedProductionDistribution();
    $this->artisan('roles:migrate-legacy', ['--dry-run' => true])->assertSuccessful()
        ->expectsOutputToContain('guru');
    expect(DB::table('model_has_roles')->count())->toBe(0);
});

it('includes soft-deleted users', function () {
    $u = User::factory()->tas()->create();
    DB::table('model_has_roles')->delete();
    $u->delete();
    $this->artisan('roles:migrate-legacy');
    expect(User::withTrashed()->find($u->id)->hasRole(Role::Tas))->toBeTrue();
});
