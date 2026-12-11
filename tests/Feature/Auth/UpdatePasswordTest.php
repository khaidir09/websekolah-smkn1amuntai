<?php

use App\Models\User;

it('rejects a wrong current password', function () {
    $u = User::factory()->create(['password' => 'lama12345']);

    $this->actingAs($u)->putJson('/api/v1/auth/user/password', [
        'current_password' => 'salah', 'password' => 'baru12345', 'password_confirmation' => 'baru12345',
    ])->assertStatus(422)->assertJsonValidationErrors('current_password')
        ->assertJsonPath('errors.current_password.0', __('The provided password does not match your current password.'));
});

it('changes the password when the current one is right', function () {
    $u = User::factory()->create(['password' => 'lama12345']);

    $this->actingAs($u)->putJson('/api/v1/auth/user/password', [
        'current_password' => 'lama12345', 'password' => 'baru12345', 'password_confirmation' => 'baru12345',
    ])->assertOk();

    app('auth')->forgetGuards();
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'baru12345'])->assertOk();
});
