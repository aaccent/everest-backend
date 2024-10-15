<?php

namespace App\Modules\Catalog\Http\Requests;

use OpenApi\Attributes as OA;
use Illuminate\Foundation\Http\FormRequest;

class GetComplexBuildingProgressRequest extends FormRequest
{
    /**
     * @return array<string, array<string>>
     */
    #[OA\Schema(
        schema: 'GetComplexBuildingProgressRequest',
        description: 'Получение хода строительства',
        properties: [
            new OA\Property(
                property: 'dateFrom',
                description: 'Количество элементов на странице',
                type: 'date',
            ),
            new OA\Property(
                property: 'dateTo',
                description: 'Номер текущей страницы',
                type: 'date',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'dateFrom' => ['required', 'date'],
            'dateTo' => ['required', 'date']
        ];
    }
}
