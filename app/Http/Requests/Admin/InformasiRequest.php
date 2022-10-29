<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class InformasiRequest extends FormRequest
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
            'title' => [
                'required',
                'string',
                'max:191',
            ],
            'description' => [
                'required',
            ],
            'document' => [
                'mimes:doc,docx,pdf,xls,xlsx,ppt,pptx,png,jpeg,jpg,zip,rar',
            ],
        ];

        return $rules;
    }
}
