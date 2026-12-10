<?php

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
