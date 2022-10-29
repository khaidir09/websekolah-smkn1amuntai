<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AboutRequest extends FormRequest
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
            'sambutan' => [
                'required',
            ],
            'photo' => [
                'required',
                'image',
            ],
            'visi' => [
                'required',
            ],
            'misi' => [
                'required',
            ],
            'tujuan' => [
                'required',
            ],
            'sasaran' => [
                'required',
            ],
            'lambang' => [
                'required',
                'image',
            ],
            'lagu' => [
                'required',
            ],
            'jam' => [
                'required',
            ],
            'kalender' => [
                'required',
                'image',
            ],
            'kelas_10' => [
                'required',
                'string',
            ],
            'kelas_10_mm' => [
                'required',
                'string',
            ],
            'kelas_10_tkj' => [
                'required',
                'string',
            ],
            'kelas_10_bdp' => [
                'required',
                'string',
            ],
            'kelas_10_akl' => [
                'required',
                'string',
            ],
            'kelas_10_otkp' => [
                'required',
                'string',
            ],
            'kelas_10_fkk' => [
                'required',
                'string',
            ],
            'kelas_11' => [
                'required',
                'string',
            ],
            'kelas_11_mm' => [
                'required',
                'string',
            ],
            'kelas_11_tkj' => [
                'required',
                'string',
            ],
            'kelas_11_bdp' => [
                'required',
                'string',
            ],
            'kelas_11_akl' => [
                'required',
                'string',
            ],
            'kelas_11_otkp' => [
                'required',
                'string',
            ],
            'kelas_11_fkk' => [
                'required',
                'string',
            ],
            'kelas_12' => [
                'required',
                'string',
            ],
            'kelas_12_mm' => [
                'required',
                'string',
            ],
            'kelas_12_tkj' => [
                'required',
                'string',
            ],
            'kelas_12_bdp' => [
                'required',
                'string',
            ],
            'kelas_12_akl' => [
                'required',
                'string',
            ],
            'kelas_12_otkp' => [
                'required',
                'string',
            ],
            'kelas_12_fkk' => [
                'required',
                'string',
            ],
        ];

        return $rules;
    }
}
