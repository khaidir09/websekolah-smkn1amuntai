<?php

namespace App\Http\Resources\Account;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Informasi pribadi siswa, hanya baca. Data akan disinkron dari sistem data sekolah, jadi tidak ada endpoint ubah.
 *
 * @mixin User
 *
 * @property User $resource
 */
class PersonalInfoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'editable' => false,
            'student' => [
                'name' => $this->name,
                'nisn' => $this->nisn,
                'nik' => $this->nik,
                'gender' => $this->genders,
                'religion' => $this->religion,
                'birth_place' => $this->birth_place,
                'birth_date' => $this->resource->birth_date?->toDateString(),
                'phone_number' => $this->phone_number,
                'kip_owner' => $this->kip_owner,
            ],
            'origin_address' => $this->address('original_address', 'original_postal_code', 'origin'),
            'parent_address' => $this->address('parent_address', 'parent_postal_code', 'parent'),
            'current_address' => $this->address('address', 'postal_code', 'now'),
            'father' => $this->parent('father'),
            'mother' => $this->parent('mother'),
        ];
    }

    /** @return array<string, string|null> */
    private function address(string $street, string $postal, string $prefix): array
    {
        return [
            'address' => $this->{$street},
            'province' => $this->{$prefix.'Province'}?->name,
            'regency' => $this->{$prefix.'Regency'}?->name,
            'district' => $this->{$prefix.'District'}?->name,
            'postal_code' => $this->{$postal},
        ];
    }

    /** @return array<string, string|null> */
    private function parent(string $who): array
    {
        return [
            'name' => $this->{$who.'_name'},
            'nik' => $this->{$who.'_nik'},
            'birth_date' => $this->{$who.'_birth_date'}?->toDateString(),
            'education' => $this->{$who.'_education'},
            'job' => $this->{$who.'_job'},
            'income' => $this->{$who.'_income'},
            'phone_number' => $this->{$who.'_phone_number'},
            'email' => $this->{$who.'_email'},
        ];
    }
}
