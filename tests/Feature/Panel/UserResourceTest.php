<?php

use App\Enums\Role;
use App\Filament\Admin\Resources\Users\Pages\CreateUser;
use App\Filament\Admin\Resources\Users\Pages\EditUser;
use App\Filament\Admin\Resources\Users\Pages\ListUsers;
use App\Filament\Admin\Resources\Users\UserResource;
use App\Models\ClassRoom;
use App\Models\User;
use App\Notifications\Auth\QueuedResetPassword;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Notification;

use function Pest\Livewire\livewire;

beforeEach(function () {
    Filament::setCurrentPanel('admin');
    $this->admin = User::factory()->admin()->create();
    $this->actingAs($this->admin);
});

it('creates an account with roles and class, without a usable known password', function () {
    $kelas = ClassRoom::factory()->create();

    livewire(CreateUser::class)
        ->fillForm([
            'name' => 'Guru Baru', 'email' => 'baru@smkn1amuntai.sch.id',
            'roles' => [UserResource::roleId(Role::Guru), UserResource::roleId(Role::WaliKelas)],
            'class_rooms_id' => $kelas->id,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $user = User::where('email', 'baru@smkn1amuntai.sch.id')->sole();
    expect($user->hasRole(Role::Guru))->toBeTrue()
        ->and($user->hasRole(Role::WaliKelas))->toBeTrue()
        ->and($user->class_rooms_id)->toBe($kelas->id)
        ->and($user->getAuthPassword())->toStartWith('$2y$');
});

it('requires a class for wali kelas', function () {
    livewire(CreateUser::class)
        ->fillForm(['name' => 'X', 'email' => 'x@x.test', 'roles' => [UserResource::roleId(Role::WaliKelas)]])
        ->call('create')
        ->assertHasFormErrors(['class_rooms_id' => 'required']);
});

it('changes roles and class on edit and ignores forbidden fields', function () {
    $user = User::factory()->guru()->create();
    $kelas = ClassRoom::factory()->create();

    livewire(EditUser::class, ['record' => $user->getRouteKey()])
        ->fillForm([
            'roles' => [UserResource::roleId(Role::Guru), UserResource::roleId(Role::Osis)],
            'class_rooms_id' => $kelas->id,
        ])
        ->set('data.is_admin', true)
        ->set('data.status', 'Admin')
        ->call('save')
        ->assertHasNoFormErrors();

    $user->refresh();
    expect($user->getRoleNames()->sort()->values()->all())->toBe(['guru', 'osis'])
        ->and($user->class_rooms_id)->toBe($kelas->id)
        ->and($user->is_admin)->toBeFalse()
        ->and($user->status)->toBe('Guru');
});

it('resets email verification when an admin changes the email', function () {
    $user = User::factory()->guru()->create();

    livewire(EditUser::class, ['record' => $user->getRouteKey()])
        ->fillForm(['email' => 'ganti@smkn1amuntai.sch.id'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($user->fresh()->email_verified_at)->toBeNull();
});

it('prevents an admin from removing their own admin role', function () {
    livewire(EditUser::class, ['record' => $this->admin->getRouteKey()])
        ->fillForm(['roles' => [UserResource::roleId(Role::Guru)]])
        ->call('save')
        ->assertHasFormErrors(['roles']);

    expect($this->admin->fresh()->hasRole(Role::Admin))->toBeTrue();
});

it('cannot delete itself', function () {
    livewire(ListUsers::class)->assertActionHidden(TestAction::make('delete')->table($this->admin));
});

it('sends an activation link', function () {
    Notification::fake();
    $user = User::factory()->siswa()->create();

    livewire(ListUsers::class)->callAction(TestAction::make('sendActivationLink')->table($user));

    Notification::assertSentTo($user, QueuedResetPassword::class);
});

it('filters by role', function () {
    $guru = User::factory()->guru()->create();
    $siswa = User::factory()->siswa()->create();

    livewire(ListUsers::class)
        ->filterTable('roles', UserResource::roleId(Role::Siswa))
        ->assertCanSeeTableRecords([$siswa])
        ->assertCanNotSeeTableRecords([$guru]);
});

it('is forbidden for osis', function () {
    $this->actingAs(User::factory()->osis()->create());
    // Sesi baru agar AuthenticateSession tidak mengeluarkan user.
    $this->flushSession();
    $this->get('/admin/pengguna')->assertForbidden();
});
