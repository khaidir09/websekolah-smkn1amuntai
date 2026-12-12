<?php

namespace App\Providers;

use App\Actions\Fortify\AuthenticateUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Http\Responses\PasswordResetLinkResponse;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class FortifyServiceProvider extends ServiceProvider
{
    /** Route Fortify => nama rate limiter. */
    public const THROTTLED_ROUTES = [
        'password.email' => 'password-reset',
        'password.update' => 'password-reset',
        'user-password.update' => 'password-reset',
    ];

    public function register(): void
    {
        $this->app->bind(SuccessfulPasswordResetLinkRequestResponse::class, PasswordResetLinkResponse::class);
        $this->app->bind(FailedPasswordResetLinkRequestResponse::class, PasswordResetLinkResponse::class);
    }

    public function boot(): void
    {
        Fortify::authenticateUsing(new AuthenticateUser);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        // Tautan di email mengarah ke frontend, bukan ke API.
        ResetPassword::createUrlUsing(fn ($user, string $token) => rtrim(config('app.frontend_url'), '/')
            .'/reset-password?'.http_build_query(['token' => $token, 'email' => $user->getEmailForPasswordReset()]));

        VerifyEmail::createUrlUsing(function ($user) {
            $signed = URL::temporarySignedRoute(
                'verification.verify',
                now()->addMinutes(config('auth.verification.expire', 60)),
                ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())],
            );

            return rtrim(config('app.frontend_url'), '/').'/verifikasi-email?'.http_build_query(['url' => $signed]);
        });

        // Kunci bawaan Fortify mentransliterasi email, sehingga varian beraksen (collation unicode_ci) berbagi bucket.
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by(app(LoginRateLimiter::class)->throttleKeyFor($request))
            ->response(fn ($request, array $headers) => response()->json(
                ['message' => __('auth.throttle', ['seconds' => $headers['Retry-After'] ?? 60])], 429, $headers)));

        // Fortify tidak memberi limiter untuk route berikut, jadi throttle dipasang setelah rutenya terdaftar.
        RateLimiter::for('password-reset', fn (Request $request) => [
            Limit::perMinute(5)->by('minute:'.$request->ip()),
            Limit::perHour(30)->by('hour:'.$request->ip()),
        ]);

        $this->app->booted(function () {
            $routes = $this->app['router']->getRoutes();
            $routes->refreshNameLookups();
            foreach (self::THROTTLED_ROUTES as $name => $limiter) {
                $routes->getByName($name)?->middleware('throttle:'.$limiter);
            }
        });
    }
}
