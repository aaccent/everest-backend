<?php

namespace App\Modules\Tool\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendFeedBackRequest extends FormRequest
{
    /**
     * @return array<string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'phone' => ['required'],
            'text' => ['required'],
        ];
    }
}
