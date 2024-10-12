<?php

namespace App\Modules\Catalog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class GetNewBuildingComplexDetailLayoutTypesRequest extends FormRequest
{
    /**
     * @return array<string, array<string>>
     */
    #[OA\Schema(
        schema: 'GetNewBuildingComplexDetailLayoutTypesRequest',
        properties: [
            new OA\Property(
                property: 'page',
                description: 'Номер страницы',
                type: 'integer',
            ),
            new OA\Property(
                property: 'perPage',
                description: 'Кол-во записей',
                type: 'integer',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'page' => ['integer'],
            'perPage' => ['integer', 'max:100']
        ];
    }
}
