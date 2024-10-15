<?php

namespace App\Modules\Tool\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetDocumentsByComplexCodeRequest extends FormRequest
{

    public function rules(): array
    {
        return [
            'complexCode' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'complexCode.required' => 'Код ЖК обязателен для передачи.',
        ];
    }
}
