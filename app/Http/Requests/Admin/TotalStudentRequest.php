<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TotalStudentRequest extends FormRequest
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
            'x_mm' => [
                'required',
                'string',
            ],
            'x_tkj' => [
                'required',
                'string',
            ],
            'x_bdp' => [
                'required',
                'string',
            ],
            'x_akl' => [
                'required',
                'string',
            ],
            'x_otkp' => [
                'required',
                'string',
            ],
            'x_fkk' => [
                'required',
                'string',
            ],
            'xi_mm' => [
                'required',
                'string',
            ],
            'xi_tkj' => [
                'required',
                'string',
            ],
            'xi_bdp' => [
                'required',
                'string',
            ],
            'xi_akl' => [
                'required',
                'string',
            ],
            'xi_otkp' => [
                'required',
                'string',
            ],
            'xi_fkk' => [
                'required',
                'string',
            ],
            'xii_mm' => [
                'required',
                'string',
            ],
            'xii_tkj' => [
                'required',
                'string',
            ],
            'xii_bdp' => [
                'required',
                'string',
            ],
            'xii_akl' => [
                'required',
                'string',
            ],
            'xii_otkp' => [
                'required',
                'string',
            ],
            'xii_fkk' => [
                'required',
                'string',
            ],
        ];

        return $rules;
    }
}
