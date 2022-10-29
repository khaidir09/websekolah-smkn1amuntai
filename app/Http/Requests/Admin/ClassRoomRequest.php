<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ClassRoomRequest extends FormRequest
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
        $rules = [
            'name' => [
                'required',
                'string',
                'max:191',
            ],
            'competencies_id' => [
                'required',
                'exists:competencies,id'
            ],
            'users_id' => [
                'required',
                'exists:users,id'
            ],
        ];

        return $rules;
    }
}
