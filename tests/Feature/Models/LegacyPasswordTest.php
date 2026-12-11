<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

it('accepts a legacy bcrypt cost-10 hash and does not rehash it on save', function () {
    $hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // "password"
    DB::table('users')->insert(['name' => 'Lama', 'email' => 'lama@example.test', 'password' => $hash,
        'status' => 'Siswa', 'is_admin' => 0, 'created_at' => now(), 'updated_at' => now()]);

    $u = User::where('email', 'lama@example.test')->first();
    $u->update(['name' => 'Lama Diubah']);

    expect($u->fresh()->getAuthPassword())->toBe($hash)
        ->and(Auth::attempt(['email' => 'lama@example.test', 'password' => 'password']))->toBeTrue();
});

it('casts legacy columns to native types', function () {
    $u = User::factory()->create(['is_admin' => 1, 'birth_date' => '2008-05-17']);

    expect($u->fresh()->is_admin)->toBeTrue()
        ->and($u->fresh()->birth_date->format('Y-m-d'))->toBe('2008-05-17');
});

it('keeps a legacy hash when it is assigned back, then upgrades it on login', function () {
    config(['hashing.bcrypt.rounds' => 12]);
    $hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // "password"
    DB::table('users')->insert(['name' => 'Lama', 'email' => 'lama2@example.test', 'password' => $hash,
        'status' => 'Siswa', 'is_admin' => 0, 'created_at' => now(), 'updated_at' => now()]);

    $u = User::where('email', 'lama2@example.test')->first();
    $u->fill(['password' => $hash])->save(); // misalnya form admin mengirim ulang hash yang sama

    expect($u->fresh()->getAuthPassword())->toBe($hash)
        ->and(Auth::attempt(['email' => 'lama2@example.test', 'password' => 'password']))->toBeTrue()
        ->and($u->fresh()->getAuthPassword())->toStartWith('$2y$12$');
});
