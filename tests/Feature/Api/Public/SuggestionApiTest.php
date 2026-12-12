<?php

use App\Models\Suggestion;
use App\Rules\Turnstile;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

$valid = ['name' => 'Wali Murid', 'phone_number' => '0812 3456 789', 'saran' => 'Perbanyak kegiatan literasi.'];

it('stores a suggestion when turnstile is disabled', function () use ($valid) {
    config(['services.turnstile.secret' => null]);

    $this->postJson('/api/v1/suggestions', $valid + ['id' => 999, 'deleted_at' => now()])->assertCreated()->assertJsonStructure(['message']);

    $s = Suggestion::sole();
    expect($s->id)->not->toBe(999)->and($s->deleted_at)->toBeNull()->and($s->saran)->toBe('Perbanyak kegiatan literasi.');
});

it('validates required fields and phone format', function () {
    $this->postJson('/api/v1/suggestions', ['phone_number' => 'bukan nomor'])->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'saran', 'phone_number']);
});

it('requires a valid turnstile token when a secret is configured', function () use ($valid) {
    config(['services.turnstile.secret' => 'secret']);
    Http::fake([Turnstile::VERIFY_URL => Http::sequence()->push(['success' => false])->push(['success' => true])]);

    $this->postJson('/api/v1/suggestions', $valid)->assertUnprocessable()->assertJsonValidationErrors('turnstile_token');
    $this->postJson('/api/v1/suggestions', $valid + ['turnstile_token' => 'bad'])->assertUnprocessable()->assertJsonValidationErrors('turnstile_token');
    $this->postJson('/api/v1/suggestions', $valid + ['turnstile_token' => 'good'])->assertCreated();

    expect(Suggestion::count())->toBe(1);
    Http::assertSent(fn ($req) => $req['secret'] === 'secret' && $req['response'] === 'good');
});

it('fails closed when cloudflare is unreachable', function () use ($valid) {
    config(['services.turnstile.secret' => 'secret']);
    Http::fake(fn () => throw new ConnectionException('down'));

    $this->postJson('/api/v1/suggestions', $valid + ['turnstile_token' => 'x'])->assertUnprocessable();
    expect(Suggestion::count())->toBe(0);
});

it('throttles to three suggestions per minute per ip', function () use ($valid) {
    config(['services.turnstile.secret' => null]);

    foreach (range(1, 3) as $_) {
        $this->postJson('/api/v1/suggestions', $valid)->assertCreated();
    }
    $this->postJson('/api/v1/suggestions', $valid)->assertTooManyRequests();
    expect(Suggestion::count())->toBe(3);
});

it('accepts stateless submissions from stateful frontend origins without csrf', function () use ($valid) {
    config([
        'services.turnstile.secret' => null,
        'sanctum.stateful' => ['www.smkn1amuntai.sch.id'],
    ]);

    $this->withHeader('Referer', 'https://www.smkn1amuntai.sch.id/saran')
        ->postJson('/api/v1/suggestions', $valid)
        ->assertCreated();

    expect(Suggestion::count())->toBe(1);
});
