<?php

use Illuminate\Support\Facades\Route;

it('points every controller route to an existing class and method', function () {
    foreach (Route::getRoutes() as $route) {
        $action = $route->getAction('uses');
        if (! is_string($action) || ! str_contains($action, '@')) {
            continue;
        }
        [$class, $method] = explode('@', $action);
        expect(class_exists($class))->toBeTrue("{$route->uri()}: kelas {$class} tidak ada")
            ->and(method_exists($class, $method))->toBeTrue("{$route->uri()}: {$class}@{$method} tidak ada");
    }
});

it('registers the auth routes under api/v1/auth/', function () {
    foreach (['login.store', 'logout', 'password.email', 'password.update', 'verification.verify', 'verification.send', 'user-password.update'] as $name) {
        expect(Route::has($name))->toBeTrue("route {$name} tidak ada")
            ->and(Route::getRoutes()->getByName($name)->uri())->toStartWith('api/v1/auth/');
    }
});

it('has no registration route', function () {
    expect(Route::has('register'))->toBeFalse();
    $this->postJson('/api/v1/auth/register', [])->assertNotFound();
});
