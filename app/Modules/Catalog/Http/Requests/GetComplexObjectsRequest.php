<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Tool\Dto\FilterCustomFieldDto;
use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class GetComplexObjectsRequest extends FormRequest
{

    /**
     * @return array<string, array<string>>
     */
    #[OA\Schema(
        schema: 'GetComplexObjectsRequest',
        description: '',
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
        ]
    )]
    public function rules(): array
    {
        return [
            'filter' => ['sometimes', 'array'],
            'filter.*.id' => ['required'],
            'filter.*.value' => ['required'],
        ];
    }

    /**
     * @return FilterCustomFieldDto[]
     */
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


