<?php

use App\Models\User;
use App\Notifications\Auth\QueuedResetPassword;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Route;

function productionConfig(): array
{
    return [
        'app.env' => 'production',
        'app.debug' => false,
        'app.key' => 'base64:'.base64_encode(str_repeat('k', 32)),
        'app.url' => 'https://api.smkn1amuntai.sch.id',
        'app.frontend_url' => 'https://www.smkn1amuntai.sch.id',
        'session.secure' => true,
        'session.domain' => '.smkn1amuntai.sch.id',
        'sanctum.stateful' => ['www.smkn1amuntai.sch.id'],
        'cors.allowed_origins' => ['https://www.smkn1amuntai.sch.id'],
        'trustedproxy.proxies' => '127.0.0.1',
        'queue.default' => 'database',
        'mail.default' => 'smtp',
        'services.turnstile.secret' => 'secret',
        'services.frontend.purge_url' => 'http://127.0.0.1:3000/api/_purge',
        'services.frontend.purge_token' => str_repeat('a', 64),
    ];
}

it('passes the production check with a complete production config', function () {
    $link = public_path('storage');
    $created = ! file_exists($link) && symlink(storage_path('app/public'), $link);
    foreach (['app/purifier', 'app/public'] as $dir) {
        is_dir(storage_path($dir)) || mkdir(storage_path($dir), 0775, true);
    }
    config(productionConfig());
    app()->detectEnvironment(fn () => 'production');

    try {
        $this->artisan('app:production-check')->assertSuccessful();
    } finally {
        $created && unlink($link);
        app()->detectEnvironment(fn () => 'testing');
    }
});

it('fails the production check on unsafe settings', function (string $key, mixed $value) {
    config([...productionConfig(), $key => $value]);

    $this->artisan('app:production-check')->assertFailed();
})->with([
    'debug aktif' => ['app.debug', true],
    'cookie tidak secure' => ['session.secure', false],
    'domain cookie salah' => ['session.domain', 'www.smkn1amuntai.sch.id'],
    'tanpa proxy tepercaya' => ['trustedproxy.proxies', null],
    'antrean sync' => ['queue.default', 'sync'],
    'token purge pendek' => ['services.frontend.purge_token', 'pendek'],
]);

it('uses the forwarded client IP only from trusted proxies', function () {
    Route::get('/_ip', fn (Request $request) => $request->ip());

    config(['trustedproxy.proxies' => '127.0.0.1']);
    $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
        ->get('/_ip', ['X-Forwarded-For' => '203.0.113.7'])->assertSeeText('203.0.113.7');

    $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.9'])
        ->get('/_ip', ['X-Forwarded-For' => '203.0.113.7'])->assertSeeText('198.51.100.9');
});

it('throttles forgot-password and reset-password per IP', function (string $uri, array $body) {
    for ($i = 0; $i < 5; $i++) {
        expect($this->postJson($uri, $body)->status())->not->toBe(429);
    }

    $this->postJson($uri, $body)->assertStatus(429);
})->with([
    'forgot-password' => ['/api/v1/auth/forgot-password', ['email' => 'siapa@example.test']],
    'reset-password' => ['/api/v1/auth/reset-password', ['email' => 'siapa@example.test', 'token' => 'x', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123']],
]);

it('queues the reset password email instead of sending it inside the request', function () {
    Queue::fake();
    $user = User::factory()->create();

    $this->postJson('/api/v1/auth/forgot-password', ['email' => $user->email])->assertOk();

    expect(new QueuedResetPassword('t'))->toBeInstanceOf(ShouldQueue::class);
    Queue::assertPushed(SendQueuedNotifications::class, fn ($job) => $job->notification instanceof QueuedResetPassword);
});

it('schedules housekeeping commands', function () {
    Artisan::call('schedule:list');

    expect(Artisan::output())->toContain('auth:clear-resets')->toContain('queue:prune-failed');
});
