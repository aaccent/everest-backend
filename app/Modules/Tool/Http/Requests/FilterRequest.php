<?php

namespace App\Modules\Tool\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class FilterRequest extends FormRequest
{
    #[OA\Schema(
        schema: 'FilterRequest',
        properties: [
            new OA\Property(
                property: 'chainUrl',
                description: 'Ссылка',
                type: 'string',
            ),
            new OA\Property(
                property: 'complexId',
                description: 'id complex',
                type: 'integer',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'chainUrl' => ['string'],
            'complexId' => ['integer', 'sometimes']
        ];
    }
}
