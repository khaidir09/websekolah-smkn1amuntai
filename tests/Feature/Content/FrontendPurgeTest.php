<?php

use App\Enums\Role;
use App\Events\ContentChanged;
use App\Models\News;
use App\Models\User;
use App\Support\EmployeeStats;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Defer\DeferredCallbackCollection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

beforeEach(function () {
    $this->withoutDefer();
    config(['services.frontend.purge_url' => 'http://nuxt.test/api/_purge', 'services.frontend.purge_token' => 'rahasia']);
});

it('calls the Nuxt purge endpoint with the shared token when content is saved', function () {
    Http::fake(['nuxt.test/*' => Http::response(['purged' => 3])]);

    News::factory()->create();

    Http::assertSent(fn (Request $r) => $r->url() === 'http://nuxt.test/api/_purge'
        && $r->method() === 'POST'
        && $r->hasHeader('X-Purge-Token', 'rahasia')
        && $r['type'] === 'news' && $r['action'] === 'saved');
});

it('purges only once per request even when many models change', function () {
    $this->withDefer();
    Http::fake(['nuxt.test/*' => Http::response(['purged' => 1])]);

    News::factory()->count(3)->create();

    $deferred = app(DeferredCallbackCollection::class);
    expect($deferred)->toHaveCount(1);
    Http::assertNothingSent();

    $deferred->invoke();
    Http::assertSentCount(1);
});

it('does nothing when purge is not configured', function () {
    config(['services.frontend.purge_url' => null]);
    Http::fake();

    News::factory()->create();

    Http::assertNothingSent();
});

it('never breaks saving when Nuxt is down or rejects the token', function () {
    Log::spy();
    Http::fake(['nuxt.test/*' => fn () => throw new ConnectionException('Connection refused')]);
    $news = News::factory()->create();
    expect($news->exists)->toBeTrue();

    Http::fake(['nuxt.test/*' => Http::response(['message' => 'Unauthorized'], 401)]);
    News::factory()->create();

    Log::shouldHaveReceived('warning')->twice();
});

it('treats public account changes as content changes and refreshes employee stats', function () {
    Event::fake([ContentChanged::class]);
    $user = User::factory()->create(['status_pegawai' => 'PNS']);
    Event::assertDispatched(ContentChanged::class, fn ($e) => $e->type === 'users' && $e->id === $user->id);

    Cache::put(EmployeeStats::CACHE_KEY, ['stale' => true]);
    $user->update(['status_pegawai' => 'PPPK']);
    expect(Cache::has(EmployeeStats::CACHE_KEY))->toBeFalse();

    Event::fake([ContentChanged::class]);
    $user->update(['phone_number' => '08123', 'address' => 'Jl. Rahasia']);
    Event::assertNotDispatched(ContentChanged::class);

    $user->delete();
    Event::assertDispatched(ContentChanged::class, fn ($e) => $e->type === 'users' && $e->action === 'deleted');

    Event::fake([ContentChanged::class]);
    $user->restore();
    Event::assertDispatched(ContentChanged::class, fn ($e) => $e->type === 'users' && $e->action === 'saved');
});

it('treats role changes as content changes', function () {
    $user = User::factory()->create();
    Event::fake([ContentChanged::class]);
    Cache::put(EmployeeStats::CACHE_KEY, ['stale' => true]);

    $user->assignRole(Role::Guru);

    Event::assertDispatched(ContentChanged::class, fn ($e) => $e->type === 'users' && $e->id === $user->id);
    expect(Cache::has(EmployeeStats::CACHE_KEY))->toBeFalse();
});
