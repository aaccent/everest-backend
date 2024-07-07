<?php

namespace App\Modules\Catalog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class CatalogRequest extends FormRequest
{

    /**
     * @return array<string, array<string>>
     */
    #[OA\Schema(
        schema: 'CatalogRequest',
        properties: [
            new OA\Property(
                property: 'query.chainUrl',
                description: 'Ссылка',
                type: 'string',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'query.chainUrl' => ['sometimes', 'string'],
        ];
    }
}
