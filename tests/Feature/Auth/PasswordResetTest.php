<?php

use App\Models\User;
use App\Notifications\Auth\QueuedResetPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

beforeEach(fn () => config(['app.frontend_url' => 'https://www.smkn1amuntai.sch.id']));

function resetTokenFor(User $user): string
{
    $token = null;
    Notification::assertSentTo($user, QueuedResetPassword::class, function ($n) use (&$token) {
        $token = $n->token;

        return true;
    });

    return $token;
}

it('sends a reset link pointing to the frontend', function () {
    Notification::fake();
    $u = User::factory()->create();

    $this->postJson('/api/v1/auth/forgot-password', ['email' => $u->email])->assertOk();

    Notification::assertSentTo($u, QueuedResetPassword::class, function ($n) use ($u) {
        return str_starts_with($n->toMail($u)->actionUrl, 'https://www.smkn1amuntai.sch.id/reset-password?token=');
    });
});

it('answers unknown emails exactly like known ones', function () {
    Notification::fake();
    $u = User::factory()->create();

    $known = $this->postJson('/api/v1/auth/forgot-password', ['email' => $u->email]);
    $unknown = $this->postJson('/api/v1/auth/forgot-password', ['email' => 'tidak-ada@example.test']);

    expect($unknown->status())->toBe($known->status())
        ->and($unknown->json())->toBe($known->json())
        ->and($known->json('message'))->toBe(__('passwords.sent_generic'));
    Notification::assertSentTimes(QueuedResetPassword::class, 1);
});

it('answers throttled requests with the same generic response', function () {
    Notification::fake();
    $u = User::factory()->create();

    $first = $this->postJson('/api/v1/auth/forgot-password', ['email' => $u->email]);
    $second = $this->postJson('/api/v1/auth/forgot-password', ['email' => $u->email]);

    expect($second->status())->toBe($first->status())->and($second->json())->toBe($first->json());
    Notification::assertSentTimes(QueuedResetPassword::class, 1);
});

it('resets the password, verifies the email, and stores the token in password_resets', function () {
    Notification::fake();
    $u = User::factory()->unverified()->create(['password' => 'lama12345']);

    $this->postJson('/api/v1/auth/forgot-password', ['email' => $u->email])->assertOk();
    expect(DB::table('password_resets')->where('email', $u->email)->count())->toBe(1);

    $this->postJson('/api/v1/auth/reset-password', [
        'token' => resetTokenFor($u), 'email' => $u->email,
        'password' => 'baru12345', 'password_confirmation' => 'baru12345',
    ])->assertOk();

    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'baru12345'])->assertOk();
    app('auth')->forgetGuards();
    $this->postJson('/api/v1/auth/logout')->assertNoContent();
    app('auth')->forgetGuards();
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'lama12345'])->assertStatus(422);
    expect($u->fresh()->email_verified_at)->not->toBeNull();
});

it('rejects an invalid token without side effects', function () {
    $u = User::factory()->unverified()->create(['password' => 'lama12345']);

    $this->postJson('/api/v1/auth/reset-password', [
        'token' => 'salah', 'email' => $u->email,
        'password' => 'baru12345', 'password_confirmation' => 'baru12345',
    ])->assertStatus(422)->assertJsonValidationErrors('email');

    expect($u->fresh()->email_verified_at)->toBeNull();
    $this->postJson('/api/v1/auth/login', ['email' => $u->email, 'password' => 'lama12345'])->assertOk();
});

it('answers reset with unknown email exactly like a known email with a bad token', function () {
    $u = User::factory()->create();
    $payload = ['token' => 'salah', 'password' => 'baru12345', 'password_confirmation' => 'baru12345'];

    $known = $this->postJson('/api/v1/auth/reset-password', $payload + ['email' => $u->email]);
    $unknown = $this->postJson('/api/v1/auth/reset-password', $payload + ['email' => 'tidak-ada@example.test']);

    expect($known->status())->toBe(422)
        ->and($unknown->status())->toBe($known->status())
        ->and($unknown->json())->toBe($known->json())
        ->and($known->json('errors.email.0'))->toBe(__('passwords.token'));
});
