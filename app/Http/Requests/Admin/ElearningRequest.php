<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ElearningRequest extends FormRequest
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
            'judul_materi' => [
                'required',
                'string',
                'max:255',
            ],
            'courses_id' => [
                'required',
                'exists:courses,id'
            ],
            'class' => [
                'required',
                'string',
                'max:50',
            ],
            'competencies_id' => [
                'required',
                'exists:competencies,id'
            ],
            'users_id' => [
                'required',
                'exists:users,id'
            ],
            'document' => [
                'mimes:doc,docx,pdf,xls,xlsx,ppt,pptx',
            ],
        ];

        return $rules;
    }
}
