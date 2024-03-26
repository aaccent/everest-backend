<?php

namespace App\Modules\Account\Http\Requests\Authentication;

use Illuminate\Foundation\Http\FormRequest;

class AuthenticationRequest extends FormRequest
{
    /**
     * @return array<string>
     */
    public function rules(): array
    {
        return [

        ];
    }

    /**
     * @return array<string>
     */
    public function messages(): array
    {
        return [

        ];
    }
}
