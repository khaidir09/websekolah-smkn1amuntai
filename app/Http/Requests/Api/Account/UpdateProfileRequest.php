<?php

namespace App\Http\Requests\Api\Account;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Ubah akun sendiri. Hanya email yang diterima; field lain di body diabaikan (data induk dari sistem data sekolah,
 * password lewat PUT /auth/user/password).
 */
class UpdateProfileRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower(trim($this->input('email')))]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            // Tanpa whereNull(deleted_at): kolom email unik di DB, termasuk akun yang sudah dihapus.
            'email' => ['required', 'string', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'current_password' => ['required', 'string', 'current_password:web'],
        ];
    }

    public function attributes(): array
    {
        return ['email' => 'email', 'current_password' => 'password saat ini'];
    }
}
