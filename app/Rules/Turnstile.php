<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Memverifikasi token Cloudflare Turnstile ke siteverify.
 * Kalau `services.turnstile.secret` kosong (dev lokal), pemeriksaan dilewati. Di produksi secret wajib diisi.
 */
class Turnstile implements ValidationRule
{
    public const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public function __construct(private readonly ?string $ip = null) {}

    public static function enabled(): bool
    {
        return filled(config('services.turnstile.secret'));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! self::enabled()) {
            return;
        }

        if (! is_string($value) || $value === '' || strlen($value) > 2048) {
            $fail('Verifikasi anti-spam gagal. Muat ulang halaman lalu coba lagi.');

            return;
        }

        try {
            $ok = Http::asForm()->timeout(5)->post(self::VERIFY_URL, array_filter([
                'secret' => config('services.turnstile.secret'),
                'response' => $value,
                'remoteip' => $this->ip,
            ]))->json('success') === true;
        } catch (ConnectionException) {
            $ok = false;
        }

        if (! $ok) {
            $fail('Verifikasi anti-spam gagal. Muat ulang halaman lalu coba lagi.');
        }
    }
}
