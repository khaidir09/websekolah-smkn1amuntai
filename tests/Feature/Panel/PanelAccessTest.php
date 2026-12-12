<?php

use App\Auth\LegacyRoleMapper;
use App\Enums\Role;
use App\Models\ClassRoom;
use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use function Pest\Livewire\livewire;

it('redirects guests to the panel login page', function (string $panel) {
    $this->get("/{$panel}")->assertRedirect("/{$panel}/login");
})->with(['admin', 'guru']);

it('grants panel access per role', function (string $state, int $admin, int $guru) {
    $user = User::factory()->{$state}()->create();

    $this->actingAs($user)->get('/admin')->assertStatus($admin);
    $this->actingAs($user)->get('/guru')->assertStatus($guru);
})->with([
    'admin (factory: juga guru)' => ['admin', 200, 200],
    'osis' => ['osis', 200, 403],
    'guru' => ['guru', 403, 200],
    'tas' => ['tas', 403, 403],
    'siswa' => ['siswa', 403, 403],
]);

it('lets a wali kelas into the guru panel', function () {
    $kelas = ClassRoom::factory()->create();
    $this->actingAs(User::factory()->waliKelas($kelas->id)->create())->get('/guru')->assertOk();
});

function panelLegacyUser(string $hash, string $status = 'Guru'): User
{
    $id = DB::table('users')->insertGetId([
        'name' => 'Lama', 'email' => 'lama'.uniqid().'@example.test', 'password' => $hash,
        'status' => $status, 'is_admin' => 0, 'created_at' => now(), 'updated_at' => now(),
    ]);
    $user = User::findOrFail($id);
    Role::ensureExist();
    $user->syncRoles(LegacyRoleMapper::rolesFor($user));

    return $user;
}

it('logs into the guru panel with a $2a$ hash and rehashes it', function () {
    Filament::setCurrentPanel('guru');
    $user = panelLegacyUser('$2a$'.substr(password_hash('password', PASSWORD_BCRYPT, ['cost' => 10]), 4));

    livewire(Login::class)
        ->fillForm(['email' => $user->email, 'password' => 'password'])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->getAuthPassword())->toStartWith('$2y$');
});

it('rejects an md5 hash on panel login without a 500', function () {
    Filament::setCurrentPanel('guru');
    Log::spy();
    $user = panelLegacyUser(md5('password'));

    livewire(Login::class)
        ->fillForm(['email' => $user->email, 'password' => 'password'])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
    Log::shouldHaveReceived('warning')->with('Hash password tidak dikenali', ['user_id' => $user->id])->once();
});

it('refuses panel login for a role without access', function () {
    Filament::setCurrentPanel('admin');
    $user = User::factory()->siswa()->create(['password' => 'rahasia123']);

    livewire(Login::class)
        ->fillForm(['email' => $user->email, 'password' => 'rahasia123'])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();
});

it('redirects to the site home page after logging out of a panel', function (string $panel, string $state) {
    $this->actingAs(User::factory()->{$state}()->create())
        ->post("/{$panel}/logout")
        ->assertRedirect(config('app.frontend_url'));

    $this->assertGuest();
})->with([
    'admin' => ['admin', 'admin'],
    'guru' => ['guru', 'guru'],
]);
