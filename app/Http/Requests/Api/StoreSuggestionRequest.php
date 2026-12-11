<?php

namespace App\Http\Requests\Api;

use App\Rules\Turnstile;
use Illuminate\Foundation\Http\FormRequest;

class StoreSuggestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191'],
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s().]{6,20}$/'],
            'saran' => ['required', 'string', 'max:5000'],
            'turnstile_token' => [Turnstile::enabled() ? 'required' : 'nullable', new Turnstile($this->ip())],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'phone_number' => 'nomor HP',
            'saran' => 'saran',
            'turnstile_token' => 'verifikasi anti-spam',
        ];
    }
}
