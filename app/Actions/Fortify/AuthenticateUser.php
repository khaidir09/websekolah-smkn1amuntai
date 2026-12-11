<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/** Autentikasi dengan dukungan hash lama (`$2a$`/`$2b$` dari PHP lama) dan upgrade otomatis. */
class AuthenticateUser
{
    public function __invoke(Request $request): ?User
    {
        $user = User::where('email', $request->input('email'))->first();
        $password = (string) $request->input('password');

        if (! $user) {
            // Hash tiruan agar waktu respons tidak membocorkan email yang terdaftar.
            // Cost 10 = cost hash lama (Laravel 8), jadi waktunya sama dengan akun lama sampai
            // di-rehash saat login. Tinjau ulang cost-nya saat peralihan (Fase 7).
            Hash::check($password, '$2y$10$08LUGnfREapiwojaEqwD4e1x.BlNvnL8YTX/Asmfpj65r/STT5pi.');

            return null;
        }

        if ($password === '') {
            return null;
        }

        $hash = $user->getAuthPassword();
        $isBcryptVariant = str_starts_with($hash, '$2a$') || str_starts_with($hash, '$2b$');

        try {
            $valid = $isBcryptVariant ? password_verify($password, $hash) : Hash::check($password, $hash);
        } catch (RuntimeException) {
            Log::warning('Hash password tidak dikenali', ['user_id' => $user->id]);

            return null;
        }

        if (! $valid) {
            return null;
        }

        if ($isBcryptVariant || Hash::needsRehash($hash)) {
            // Plaintext: cast `hashed` pada User yang akan membuat hash baru.
            $user->forceFill(['password' => $password])->save();
        }

        return $user;
    }
}
