<?php

use App\Models\ClassRoom;
use App\Models\User;
use App\Notifications\Auth\QueuedVerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

it('rejects guests on every /me endpoint with 401', function (string $method, string $uri) {
    $this->json($method, $uri)->assertUnauthorized();
})->with([
    ['GET', '/api/v1/me'],
    ['GET', '/api/v1/me/profile'],
    ['PUT', '/api/v1/me/profile'],
    ['GET', '/api/v1/me/personal-info'],
    ['POST', '/api/v1/me/avatar'],
]);

it('shows a student profile with class, competency and homeroom teacher', function () {
    $class = ClassRoom::factory()->create(['name' => 'XII TKJ 1']);
    $u = User::factory()->siswa($class->id)->create(['nisn' => '0012345678']);

    $this->actingAs($u)->getJson('/api/v1/me/profile')
        ->assertOk()
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertJsonPath('data.name', $u->name)
        ->assertJsonPath('data.nisn', '0012345678')
        ->assertJsonPath('data.roles', ['siswa'])
        ->assertJsonPath('data.class_room.name', 'XII TKJ 1')
        ->assertJsonPath('data.class_room.competency', $class->competency->name)
        ->assertJsonPath('data.class_room.homeroom_teacher', $class->user->name)
        ->assertJsonMissingPath('data.password');
});

it('returns a null class room for staff', function () {
    $this->actingAs(User::factory()->tas()->create(['nip' => '1987']))->getJson('/api/v1/me/profile')
        ->assertOk()->assertJsonPath('data.class_room', null)->assertJsonPath('data.nip', '1987');
});

it('changes the email with the current password and asks for re-verification', function () {
    Notification::fake();
    $u = User::factory()->siswa()->create(['password' => 'rahasia123']);

    $this->actingAs($u)->putJson('/api/v1/me/profile', ['email' => 'Baru@Example.test', 'current_password' => 'rahasia123'])
        ->assertOk()->assertJsonPath('data.email', 'baru@example.test')->assertJsonPath('data.email_verified', false);

    expect($u->fresh()->email)->toBe('baru@example.test')
        ->and($u->fresh()->email_verified_at)->toBeNull();
    Notification::assertSentTo($u, QueuedVerifyEmail::class);
});

it('keeps verification when the email is unchanged', function () {
    Notification::fake();
    $u = User::factory()->siswa()->create(['email' => 'sama@example.test', 'password' => 'rahasia123']);

    $this->actingAs($u)->putJson('/api/v1/me/profile', ['email' => 'SAMA@example.test', 'current_password' => 'rahasia123'])
        ->assertOk()->assertJsonPath('data.email_verified', true);
    Notification::assertNothingSent();
});

it('rejects an email change without the right current password', function (?string $password) {
    $u = User::factory()->siswa()->create(['password' => 'rahasia123']);

    $this->actingAs($u)->putJson('/api/v1/me/profile', array_filter(['email' => 'lain@example.test', 'current_password' => $password]))
        ->assertStatus(422)->assertJsonValidationErrors('current_password');
    expect($u->fresh()->email)->not->toBe('lain@example.test');
})->with([null, 'salah']);

it('rejects an email already used by another account, including a deleted one', function () {
    $other = User::factory()->create(['email' => 'dipakai@example.test']);
    $other->delete();
    $u = User::factory()->siswa()->create(['password' => 'rahasia123']);

    $this->actingAs($u)->putJson('/api/v1/me/profile', ['email' => 'dipakai@example.test', 'current_password' => 'rahasia123'])
        ->assertStatus(422)->assertJsonValidationErrors('email');
});

// Port Task 3 Fase 0 (SelfProfileUpdateTest): field peran dan data induk tidak bisa diubah sendiri.
it('ignores forbidden fields on self update', function () {
    $class = ClassRoom::factory()->create();
    $u = User::factory()->siswa()->create(['password' => 'rahasia123', 'name' => 'Asli', 'nisn' => '1111111111']);
    $verifiedAt = $u->email_verified_at;

    $this->actingAs($u)->putJson('/api/v1/me/profile', [
        'email' => $u->email,
        'current_password' => 'rahasia123',
        'status' => 'Guru',
        'is_admin' => true,
        'class_rooms_id' => $class->id,
        'email_verified_at' => null,
        'name' => 'Palsu',
        'nisn' => '9999999999',
        'nip' => '123',
        'roles' => ['admin'],
        'password' => 'baru-sekali-123',
    ])->assertOk();

    $fresh = $u->fresh();
    expect($fresh->status)->toBe('Siswa')
        ->and($fresh->is_admin)->toBeFalse()
        ->and($fresh->class_rooms_id)->toBeNull()
        ->and($fresh->email_verified_at?->timestamp)->toBe($verifiedAt->timestamp)
        ->and($fresh->name)->toBe('Asli')
        ->and($fresh->nisn)->toBe('1111111111')
        ->and($fresh->nip)->toBeNull()
        ->and($fresh->getRoleNames()->all())->toBe(['siswa'])
        ->and(Hash::check('rahasia123', $fresh->password))->toBeTrue();
});

it('answers guests in Indonesian', function () {
    $this->getJson('/api/v1/me/profile')->assertUnauthorized()->assertJsonPath('message', 'Silakan masuk terlebih dahulu.');
});
