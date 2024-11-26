<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Tool\Dto\FilterCustomFieldDto;
use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class GetRentOneDayObjectsRequest extends FormRequest
{
    #[OA\Schema(
        schema: 'GetRentOneDayObjectsRequest',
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
            new OA\Property(
                property: 'sort',
                description: 'Метод сортировки',
                type: 'string',
                enum: [
                    'default',
                    'popularity',
                    'date',
                    'expensive_first',
                    'cheap_first',
                    'price_per_m2_expensive_first',
                    'price_per_m2_cheap_first'
                ],
                example: 'popularity'
            ),
            new OA\Property(
                property: 'perPage',
                description: 'Количество элементов на странице',
                type: 'integer',
            ),
            new OA\Property(
                property: 'page',
                description: 'Текущая страница',
                type: 'integer',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'filter' => ['sometimes', 'array'],
            'filter.*.id' => ['required'],
            'filter.*.value' => ['required'],

            'sort' => ['sometimes', 'string'],
            'perPage' => ['sometimes', 'integer'],
            'page' => ['sometimes', 'integer'],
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

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sort' => $this->input('sort', 'default'),
        ]);
    }
}
