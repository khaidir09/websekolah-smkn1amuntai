<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Dokumentasi API (Scramble) terbuka di luar produksi; di produksi hanya untuk admin.
        Gate::define('viewApiDocs', fn (?User $user = null) => ! app()->isProduction() || (bool) $user?->hasRole(Role::Admin));
    }
}
