<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|max:100',
            'email' => 'required|email',
            'avatar' => 'image',
            'status' => 'max:50',
            'nip' => 'max:100',
            'phone_number' => 'max:50',
            'address' => 'max:255',
            'status_pegawai' => 'max:255',
            'competencies_id' => [
                'exists:competencies,id'
            ],
        ];
    }
}
