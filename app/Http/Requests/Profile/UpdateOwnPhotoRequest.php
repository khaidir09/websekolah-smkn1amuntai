<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOwnPhotoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null;
    }

    public function rules()
    {
        return [
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages()
    {
        return [
            'photo.required' => 'Pilih foto terlebih dahulu.',
            'photo.image' => 'Foto profil harus berupa gambar JPG, PNG, atau WEBP.',
            'photo.mimes' => 'Foto profil harus berupa gambar JPG, PNG, atau WEBP.',
            'photo.max' => 'Foto profil maksimal 2 MB.',
        ];
    }
}
