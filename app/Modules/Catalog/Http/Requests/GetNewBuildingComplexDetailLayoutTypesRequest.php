<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Tool\Dto\FilterCustomFieldDto;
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
                property: 'filter',
                description: 'Фильтры',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'id',
                        ),
                        new OA\Property(
                            property: 'value',
                        ),
                    ],
                ),
            ),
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

    public function toFilterDto(): array
    {
        $filtersRequest = $this->input('filter');

        if (is_null($filtersRequest)) {
            return [];
        }

        $filtersArray = $filtersRequest;

        if (!is_array($filtersArray)) {
            return [];
        }

        $data = [];

        foreach ($filtersArray as $filter) {
            $data[] = new FilterCustomFieldDto(
                customFieldId: $filter['id'],
                value: $filter['value']
            );
        }

        return $data;
    }
}
