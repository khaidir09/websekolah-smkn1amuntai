<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * Memeriksa konfigurasi produksi sebelum dan sesudah peralihan (lihat docs/deploy/peralihan.md).
 * Keluar dengan kode 1 kalau ada pemeriksaan wajib yang gagal; peringatan tidak menggagalkan.
 */
#[Signature('app:production-check')]
#[Description('Periksa konfigurasi env produksi (cookie, CORS, proxy, antrean, email, direktori writable)')]
class ProductionCheck extends Command
{
    public function handle(): int
    {
        $frontendUrl = (string) config('app.frontend_url');
        $frontendHost = (string) parse_url($frontendUrl, PHP_URL_HOST);
        $sessionDomain = (string) config('session.domain');
        $appHost = (string) parse_url((string) config('app.url'), PHP_URL_HOST);

        // [wajib?, label, lolos?]
        $checks = [
            [true, 'APP_ENV=production', app()->isProduction()],
            [true, 'APP_DEBUG=false', ! config('app.debug')],
            [true, 'APP_KEY terisi', filled(config('app.key'))],
            [true, 'APP_URL memakai https', str_starts_with((string) config('app.url'), 'https://')],
            [true, 'FRONTEND_URL memakai https', str_starts_with($frontendUrl, 'https://')],
            [true, 'SESSION_SECURE_COOKIE=true', (bool) config('session.secure')],
            [true, 'SESSION_DOMAIN mencakup host frontend dan API', $sessionDomain !== ''
                && self::coveredBy($frontendHost, $sessionDomain) && self::coveredBy($appHost, $sessionDomain)],
            [true, 'SANCTUM_STATEFUL_DOMAINS memuat host frontend', in_array($frontendHost, (array) config('sanctum.stateful'), true)],
            [true, 'CORS_ALLOWED_ORIGINS memuat FRONTEND_URL', in_array(rtrim($frontendUrl, '/'), (array) config('cors.allowed_origins'), true)],
            [true, 'TRUSTED_PROXIES terisi', filled(config('trustedproxy.proxies'))],
            [true, 'QUEUE_CONNECTION bukan sync', config('queue.default') !== 'sync'],
            [true, 'MAIL_MAILER mengirim email sungguhan', ! in_array(config('mail.default'), ['log', 'array'], true)],
            [true, 'TURNSTILE_SECRET_KEY terisi', filled(config('services.turnstile.secret'))],
            [true, 'FRONTEND_PURGE_URL dan FRONTEND_PURGE_TOKEN (>= 32 karakter) terisi', filled(config('services.frontend.purge_url'))
                && strlen((string) config('services.frontend.purge_token')) >= 32],
            [true, 'public/storage menunjuk ke storage/app/public', is_link(public_path('storage'))
                && realpath(public_path('storage')) === realpath(storage_path('app/public'))],
            [false, 'SENTRY_LARAVEL_DSN terisi', filled(config('sentry.dsn'))],
            [false, 'LOG_LEVEL bukan debug', config('logging.channels.'.config('logging.default').'.level') !== 'debug'
                && config('logging.channels.single.level') !== 'debug'],
        ];

        foreach (['framework/cache', 'framework/sessions', 'framework/views', 'logs', 'app/public', 'app/purifier'] as $dir) {
            $path = storage_path($dir);
            $checks[] = [true, "storage/{$dir} writable", is_dir($path) && is_writable($path)];
        }

        $failed = 0;
        $this->table(['', 'Pemeriksaan', 'Jenis'], array_map(function (array $c) use (&$failed) {
            [$required, $label, $ok] = $c;
            if (! $ok && $required) {
                $failed++;
            }

            return [$ok ? 'OK' : ($required ? 'GAGAL' : 'PERINGATAN'), $label, $required ? 'wajib' : 'disarankan'];
        }, $checks));

        if ($failed > 0) {
            $this->error("{$failed} pemeriksaan wajib gagal.");

            return self::FAILURE;
        }

        $this->info('Semua pemeriksaan wajib lolos.');

        return self::SUCCESS;
    }

    /** `.smkn1amuntai.sch.id` mencakup `www.smkn1amuntai.sch.id`; tanpa titik hanya host itu sendiri. */
    private static function coveredBy(string $host, string $domain): bool
    {
        $domain = strtolower($domain);
        $host = strtolower($host);

        return str_starts_with($domain, '.')
            ? $host === ltrim($domain, '.') || str_ends_with($host, $domain)
            : $host === $domain;
    }
}
