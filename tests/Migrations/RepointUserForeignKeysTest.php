<?php

use Illuminate\Support\Facades\DB;

function repointMigration(): object
{
    return require database_path('migrations/2026_12_11_000000_repoint_user_foreign_keys_to_users.php');
}

function userFkTargets(): array
{
    return collect(DB::select(
        'SELECT TABLE_NAME AS t, REFERENCED_TABLE_NAME AS r FROM information_schema.KEY_COLUMN_USAGE
         WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME IN (?, ?)', ['users', 'backupusers']
    ))->mapWithKeys(fn ($r) => [$r->t => $r->r])->sortKeys()->all();
}

/** Kembalikan skema ke keadaan produksi: semua FK pengguna menunjuk ke backupusers. */
function toLegacyState(): void
{
    repointMigration()->down();
    expect(array_unique(array_values(userFkTargets())))->toBe(['backupusers']);
}

it('aborts before any DDL when a row points to a user missing from users', function () {
    toLegacyState();
    DB::table('backupusers')->insert(['id' => 999, 'name' => 'Hanya di backup', 'email' => 'b@x.test', 'password' => 'x', 'class_rooms_id' => 0]);
    DB::table('osis_structures')->insert(['jabatan' => 'Ketua', 'user_id' => 999]);

    expect(fn () => repointMigration()->up())->toThrow(RuntimeException::class, 'osis_structures.user_id');
    expect(array_unique(array_values(userFkTargets())))->toBe(['backupusers']);
});

it('completes a run that stopped partway', function () {
    toLegacyState();
    DB::statement('ALTER TABLE articles DROP FOREIGN KEY articles_users_id_foreign');
    DB::statement('ALTER TABLE articles ADD CONSTRAINT articles_users_id_foreign FOREIGN KEY (users_id) REFERENCES users (id)');
    DB::statement('ALTER TABLE class_rooms DROP FOREIGN KEY class_rooms_users_id_foreign');

    repointMigration()->up();

    expect(userFkTargets())->toHaveCount(8)
        ->and(array_unique(array_values(userFkTargets())))->toBe(['users']);
});

it('is a no-op when already applied', function () {
    repointMigration()->up();

    expect(array_unique(array_values(userFkTargets())))->toBe(['users']);
});
