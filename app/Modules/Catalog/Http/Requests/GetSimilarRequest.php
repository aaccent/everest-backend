<?php

namespace App\Modules\Catalog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetSimilarRequest extends FormRequest
{
    #[OA\Schema(
        schema: 'GetSimilarRequest',
        properties: [
            new OA\Property(
                property: 'objectUrl',
                description: 'поле seo_url объекта',
                type: 'string',
            ),
            new OA\Property(
                property: 'type',
                description: 'тип сортировки',
                type: 'string',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'objectUrl' => ['string'],
            'type' => ['string'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
