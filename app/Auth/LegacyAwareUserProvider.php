<?php

namespace App\Auth;

use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Provider Eloquent yang memahami hash lama: `$2a$`/`$2b$` diverifikasi dengan password_verify
 * lalu di-rehash ke `$2y$`; hash non-bcrypt (md5 dll.) dianggap kredensial salah, bukan error 500.
 * Dipakai oleh guard `web`, sehingga login panel Filament mengikuti aturan yang sama dengan Fortify.
 */
class LegacyAwareUserProvider extends EloquentUserProvider
{
    public function validateCredentials(Authenticatable $user, #[\SensitiveParameter] array $credentials): bool
    {
        $plain = $credentials['password'] ?? null;
        // Kolom password bisa NULL di data lama walaupun kontraknya string.
        $hash = (string) $user->getAuthPassword();

        if ($plain === null || $plain === '' || $hash === '') {
            return false;
        }

        if (self::isBcryptVariant($hash)) {
            return password_verify($plain, $hash);
        }

        try {
            return $this->hasher->check($plain, $hash);
        } catch (RuntimeException) {
            Log::warning('Hash password tidak dikenali', ['user_id' => $user->getAuthIdentifier()]);

            return false;
        }
    }

    public function rehashPasswordIfRequired(Authenticatable $user, #[\SensitiveParameter] array $credentials, bool $force = false): void
    {
        parent::rehashPasswordIfRequired($user, $credentials, $force || self::isBcryptVariant((string) $user->getAuthPassword()));
    }

    public static function isBcryptVariant(string $hash): bool
    {
        return str_starts_with($hash, '$2a$') || str_starts_with($hash, '$2b$');
    }
}
