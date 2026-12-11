<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetUserPassword implements ResetsUserPasswords
{
    use PasswordValidationRules;

    /**
     * Validate and reset the user's forgotten password.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function reset(User $user, array $input): void
    {
        Validator::make($input, [
            'password' => $this->passwordRules(),
        ])->validate();

        // Reset lewat tautan email membuktikan kepemilikan email, sekaligus mengaktifkan akun.
        $user->forceFill([
            'password' => $input['password'], // di-hash oleh cast `hashed`
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();
    }
}
