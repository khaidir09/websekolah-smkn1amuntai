<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EkstrakurikulerRequest extends FormRequest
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
            'mentor' => [
                'required',
                'string',
                'max:191',
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
            ],
            'photo' => [
                'image',
            ],
        ];

        return $rules;
    }
}
