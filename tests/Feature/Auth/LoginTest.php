<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/** Menyisipkan user dengan hash apa adanya (melewati cast hashed). */
function insertLegacyUser(string $hash, array $extra = []): User
{
    $id = DB::table('users')->insertGetId(array_merge([
        'name' => 'Lama', 'email' => 'lama'.uniqid().'@example.test', 'password' => $hash,
        'status' => 'Siswa', 'is_admin' => 0, 'created_at' => now(), 'updated_at' => now(),
    ], $extra));

    return User::withTrashed()->findOrFail($id);
}

it('logs in a legacy account with its old password', function () {
    $u = User::factory()->guru()->create(['password' => 'rahasia123']);
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'rahasia123'])->assertOk();
    $this->getJson('/api/v1/me')->assertOk()
        ->assertJsonPath('data.email', $u->email)->assertJsonPath('data.roles', ['guru']);
});

it('rejects a wrong password with 422 in Indonesian', function () {
    $u = User::factory()->create();
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'salah'])
        ->assertStatus(422)->assertJsonPath('errors.email.0', __('auth.failed'));
    expect(__('auth.failed'))->toContain('tidak');
});

it('upgrades a cost-10 hash on login', function () {
    config(['hashing.bcrypt.rounds' => 12]);
    $u = insertLegacyUser('$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); // "password"

    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'password'])->assertOk();

    expect($u->fresh()->getAuthPassword())->toStartWith('$2y$12$');
});

it('accepts a $2a$ hash and rehashes it to $2y$', function () {
    $hash = '$2a$'.substr(password_hash('password', PASSWORD_BCRYPT, ['cost' => 10]), 4);
    $u = insertLegacyUser($hash);

    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'password'])->assertOk();

    expect($u->fresh()->getAuthPassword())->toStartWith('$2y$')
        ->and($u->fresh()->getAuthPassword())->not->toStartWith('$2a$');
});

it('rejects an unsupported hash with 422, not 500', function () {
    Log::spy();
    $u = insertLegacyUser(md5('password'));

    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'password'])
        ->assertStatus(422);

    Log::shouldHaveReceived('warning')->with('Hash password tidak dikenali', ['user_id' => $u->id])->once();
});

it('does not log in a soft-deleted user', function () {
    $u = User::factory()->create(['password' => 'rahasia123']);
    $u->delete();

    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'rahasia123'])->assertStatus(422);
});

it('throttles after five failed attempts', function () {
    $u = User::factory()->create();
    foreach (range(1, 5) as $_) {
        $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'salah'])->assertStatus(422);
    }
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'salah'])
        ->assertStatus(429)
        ->assertJsonPath('message', fn ($m) => str_contains($m, 'Terlalu banyak percobaan'));
});

it('shares the throttle bucket between accented email variants', function () {
    $u = User::factory()->create(['email' => 'admin@x.test', 'password' => 'rahasia123']);
    foreach (range(1, 5) as $_) {
        $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'salah'])->assertStatus(422);
    }
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'salah'])->assertStatus(429);
    $this->postJson('/api/v1/auth/login', ['email' => 'ádmin@x.test', 'password' => 'rahasia123'])->assertStatus(429);
});

it('rejects an array email with 422, not 500', function () {
    $this->postJson('/api/v1/auth/login', ['email' => ['x'], 'password' => 'salah'])->assertStatus(422);
});

it('logs out', function () {
    $u = User::factory()->create(['password' => 'rahasia123']);
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'rahasia123'])->assertOk();
    $this->postJson('/api/v1/auth/logout')->assertNoContent();

    // Guard sudah ter-cache di instance aplikasi test; paksa resolve ulang.
    app('auth')->forgetGuards();
    $this->getJson('/api/v1/me')->assertUnauthorized();
});

it('returns 401 for guests and bearer tokens on /me', function () {
    $this->getJson('/api/v1/me')->assertUnauthorized();
    $this->withToken('1|abcdef')->getJson('/api/v1/me')->assertUnauthorized();
});
