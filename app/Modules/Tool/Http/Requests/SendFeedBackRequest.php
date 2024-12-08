<?php

namespace App\Modules\Tool\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class SendFeedBackRequest extends FormRequest
{
    /**
     * @return array<string, array<string|int>>
     */
    #[OA\Schema(
        schema: 'SendFeedBackRequest',
        required: ['name', 'phone', 'text', 'url'],
        properties: [
            new OA\Property(
                property: 'name',
                description: 'Имя',
                type: 'string',
            ),
            new OA\Property(
                property: 'phone',
                description: 'Телефон',
                type: 'string',
            ),
            new OA\Property(
                property: 'time',
                description: 'текст',
                type: 'string',
            ),
            new OA\Property(
                property: 'url',
                description: 'адрес страницы',
                type: 'string',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'phone' => ['required'],
            'time' => ['required'],
            'url' => ['nullable'],
        ];
    }
}
