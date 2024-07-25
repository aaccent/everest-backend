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
        required: ['name', 'phone', 'text'],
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
        ]
    )]
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'phone' => ['required'],
            'time' => ['required'],
        ];
    }
}
