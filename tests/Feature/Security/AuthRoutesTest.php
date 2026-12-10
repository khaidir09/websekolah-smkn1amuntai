<?php

namespace Tests\Feature\Security;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthRoutesTest extends TestCase
{
    public function test_no_route_points_to_missing_controller()
    {
        $missing = [];

        foreach (Route::getRoutes() as $route) {
            $uses = $route->getAction('uses');
            if (! is_string($uses) || strpos($uses, '@') === false) {
                continue;
            }
            [$class, $method] = explode('@', $uses);
            if (! class_exists($class) || ! method_exists($class, $method)) {
                $missing[] = $route->uri() . ' -> ' . $uses;
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_breeze_auth_routes_still_exist()
    {
        foreach (['login', 'logout', 'register', 'password.request', 'password.email', 'password.reset', 'password.update', 'password.confirm', 'verification.notice', 'verification.verify', 'verification.send'] as $name) {
            $this->assertTrue(Route::has($name), "route {$name} hilang");
            $this->assertStringStartsWith('App\\Http\\Controllers\\Auth\\', Route::getRoutes()->getByName($name)->getActionName());
        }
    }
}
