<?php

namespace App\Providers;

use App\Auth\LegacyAwareUserProvider;
use App\Enums\Role;
use App\Http\Responses\FilamentLogoutResponse;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\Banner;
use App\Models\ClassRoom;
use App\Models\Competency;
use App\Models\CompetencyGallery;
use App\Models\Course;
use App\Models\Download;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\FacilityGallery;
use App\Models\History;
use App\Models\Information;
use App\Models\News;
use App\Models\Organization;
use App\Models\Rule;
use App\Models\Speech;
use App\Models\Suggestion;
use App\Models\TotalStudent;
use App\Models\User;
use App\Models\VideoCategory;
use App\Models\VideoItem;
use App\Models\Vision;
use App\Policies\AdminOnlyPolicy;
use App\Policies\DownloadPolicy;
use App\Policies\EditorialPolicy;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LogoutResponse::class, FilamentLogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Auth::provider('legacy-eloquent', fn ($app, array $config) => new LegacyAwareUserProvider($app['hash'], $config['model']));

        // Model tanpa policy khusus: hanya admin. (Elearning dan User ditemukan otomatis lewat App\Policies.)
        foreach ([
            Achievement::class, Agenda::class, Banner::class, ClassRoom::class, Competency::class,
            CompetencyGallery::class, Course::class, Extracurricular::class, Facility::class,
            FacilityGallery::class, History::class, Organization::class, Rule::class, Speech::class,
            Suggestion::class, TotalStudent::class, VideoCategory::class, VideoItem::class, Vision::class,
        ] as $model) {
            Gate::policy($model, AdminOnlyPolicy::class);
        }
        Gate::policy(News::class, EditorialPolicy::class);
        Gate::policy(Information::class, EditorialPolicy::class);
        Gate::policy(Download::class, DownloadPolicy::class);

        // Tanpa personal access token: header Bearer tidak pernah dipakai untuk autentikasi.
        Sanctum::getAccessTokenFromRequestUsing(fn () => null);

        // Form saran publik: 3 per menit dan 20 per hari per IP.
        RateLimiter::for('suggestions', fn (Request $request) => [
            Limit::perMinute(3)->by('minute:'.$request->ip()),
            Limit::perDay(20)->by('day:'.$request->ip()),
        ]);

        // Dokumentasi API (Scramble) terbuka di luar produksi; di produksi hanya untuk admin.
        Gate::define('viewApiDocs', fn (?User $user = null) => ! app()->isProduction() || (bool) $user?->hasRole(Role::Admin));
    }
}
