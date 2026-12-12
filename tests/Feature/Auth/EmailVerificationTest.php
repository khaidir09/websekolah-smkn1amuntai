<?php

use App\Models\User;
use App\Notifications\Auth\QueuedVerifyEmail;
use Illuminate\Support\Facades\Notification;

beforeEach(fn () => config(['app.frontend_url' => 'https://www.smkn1amuntai.sch.id']));

function verificationUrlFor(User $user): string
{
    Notification::fake();
    test()->actingAs($user)->postJson('/api/v1/auth/email/verification-notification')->assertStatus(202);

    $link = null;
    Notification::assertSentTo($user, QueuedVerifyEmail::class, function ($n) use ($user, &$link) {
        $link = $n->toMail($user)->actionUrl;

        return true;
    });

    return $link;
}

it('sends a verification link that wraps the signed API url', function () {
    $u = User::factory()->unverified()->create();
    $link = verificationUrlFor($u);

    expect($link)->toStartWith('https://www.smkn1amuntai.sch.id/verifikasi-email?url=');
    parse_str(parse_url($link, PHP_URL_QUERY), $query);
    expect($query['url'])->toStartWith(url('/api/v1/auth/email/verify/'));
});

it('verifies via the signed url', function () {
    $u = User::factory()->unverified()->create();
    parse_str(parse_url(verificationUrlFor($u), PHP_URL_QUERY), $query);

    $this->actingAs($u)->getJson($query['url'])->assertNoContent();

    expect($u->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('rejects another user', function () {
    $u = User::factory()->unverified()->create();
    parse_str(parse_url(verificationUrlFor($u), PHP_URL_QUERY), $query);

    $this->actingAs(User::factory()->create())->getJson($query['url'])->assertForbidden();
    expect($u->fresh()->hasVerifiedEmail())->toBeFalse();
});
