<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Biodata siswa yang boleh diubah (oleh siswa sendiri atau wali kelasnya).
 * status, is_admin, class_rooms_id, email, password sengaja tidak ada.
 */
class UpdateStudentPersonalInfoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'nisn' => ['nullable', 'digits:10'],
            'nik' => ['nullable', 'digits:16'],
            'father_nik' => ['nullable', 'digits:16'],
            'mother_nik' => ['nullable', 'digits:16'],
            'father_email' => ['nullable', 'email', 'max:255'],
            'mother_email' => ['nullable', 'email', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'birth_place' => ['nullable', 'string', 'max:255'],
            'father_birth_date' => ['nullable', 'string', 'max:255'],
            'father_education' => ['nullable', 'string', 'max:255'],
            'father_income' => ['nullable', 'string', 'max:255'],
            'father_job' => ['nullable', 'string', 'max:255'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'father_phone_number' => ['nullable', 'string', 'max:255'],
            'genders' => ['nullable', 'string', 'max:255'],
            'kip_owner' => ['nullable', 'string', 'max:255'],
            'mother_birth_date' => ['nullable', 'string', 'max:255'],
            'mother_education' => ['nullable', 'string', 'max:255'],
            'mother_income' => ['nullable', 'string', 'max:255'],
            'mother_job' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_phone_number' => ['nullable', 'string', 'max:255'],
            'original_address' => ['nullable', 'string', 'max:255'],
            'original_postal_code' => ['nullable', 'string', 'max:255'],
            'parent_address' => ['nullable', 'string', 'max:255'],
            'parent_postal_code' => ['nullable', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:255'],
            'religion' => ['nullable', 'string', 'max:255'],
            'now_districts_id' => ['nullable', 'integer'],
            'now_provinces_id' => ['nullable', 'integer'],
            'now_regencies_id' => ['nullable', 'integer'],
            'origin_districts_id' => ['nullable', 'integer'],
            'origin_provinces_id' => ['nullable', 'integer'],
            'origin_regencies_id' => ['nullable', 'integer'],
            'parent_districts_id' => ['nullable', 'integer'],
            'parent_provinces_id' => ['nullable', 'integer'],
            'parent_regencies_id' => ['nullable', 'integer'],
        ];
    }
}
