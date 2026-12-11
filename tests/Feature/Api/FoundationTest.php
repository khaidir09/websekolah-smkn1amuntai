<?php

use App\Enums\Role;
use App\Models\User;

it('serves the v1 index', function () {
    $this->getJson('/api/v1')->assertOk()
        ->assertExactJson(['name' => 'SMKN 1 Amuntai', 'version' => 'v1']);
});

it('issues the sanctum csrf cookie', function () {
    $this->get('/sanctum/csrf-cookie')->assertNoContent()->assertCookie('XSRF-TOKEN');
});

it('treats the www frontend as stateful', function () {
    expect(config('sanctum.stateful'))->toContain('www.smkn1amuntai.sch.id');
});

it('shows api docs outside production', function () {
    $this->get('/docs/api')->assertOk();
    expect($this->getJson('/docs/api.json')->assertOk()->json('paths'))->toHaveKey('/');
});

it('hides api docs from guests in production', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->get('/docs/api')->assertForbidden();
});

it('redirects the backend root to api docs outside production', function () {
    $this->get('/')->assertRedirect('/docs/api');
});

it('has no backend root page in production', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->get('/')->assertNotFound();
});

it('allows credentialed CORS requests from the www frontend', function (string $uri) {
    $this->withHeaders(['Origin' => 'https://www.smkn1amuntai.sch.id'])->get($uri)
        ->assertHeader('Access-Control-Allow-Origin', 'https://www.smkn1amuntai.sch.id')
        ->assertHeader('Access-Control-Allow-Credentials', 'true');
})->with(['/api/v1', '/sanctum/csrf-cookie']);

it('never reflects a foreign origin', function () {
    $response = $this->withHeaders(['Origin' => 'https://evil.example'])->get('/api/v1');

    expect($response->headers->get('Access-Control-Allow-Origin'))->not->toBe('https://evil.example');
});

it('shows api docs in production only to users with the admin role', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->actingAs(User::factory()->create()->assignRole(Role::Admin))->get('/docs/api')->assertOk();
});

it('denies api docs in production to legacy is_admin without role', function () {
    app()->detectEnvironment(fn () => 'production');
    $user = User::factory()->create();
    $user->roles()->detach();
    $user->forceFill(['is_admin' => true])->save();

    $this->actingAs($user)->get('/docs/api')->assertForbidden();
});
