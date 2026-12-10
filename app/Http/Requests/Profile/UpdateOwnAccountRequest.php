<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Field yang boleh diubah pengguna pada halaman "Akun Saya" miliknya sendiri.
 * status, is_admin, class_rooms_id, dan email_verified_at sengaja tidak ada.
 */
class UpdateOwnAccountRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        switch ($this->user()->status) {
            case 'Siswa':
                return [
                    'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user()->id)],
                    'nisn' => ['sometimes', 'nullable', 'digits:10'],
                    'password' => ['nullable', 'string', 'min:8'],
                ];
            case 'Guru':
                return [
                    'name' => ['sometimes', 'required', 'string', 'max:255'],
                    'nip' => ['nullable', 'string', 'max:255'],
                    'phone_number' => ['nullable', 'string', 'max:255'],
                    'address' => ['nullable', 'string'],
                    'password' => ['nullable', 'string', 'min:8'],
                ];
            default: // TAS
                return [
                    'name' => ['sometimes', 'required', 'string', 'max:255'],
                    'nip' => ['nullable', 'string', 'max:255'],
                    'phone_number' => ['nullable', 'string', 'max:255'],
                    'address' => ['nullable', 'string'],
                ];
        }
    }

    /** Data siap disimpan: password di-hash bila diisi, dibuang bila kosong. */
    public function profileData(): array
    {
        $data = $this->validated();

        if (! empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        return $data;
    }
}
