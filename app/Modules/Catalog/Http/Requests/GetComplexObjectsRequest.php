<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Catalog\Enums\ObjectSortEnum;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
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
                property: 'houseNumber',
                description: 'Номер дома',
                type: 'integer',
            ),
            new OA\Property(
                property: 'orderBy',
                description: 'orderBy',
                type: 'string',
                enum: ['asc', 'desc']
            ),
            new OA\Property(
                property: 'orderByWord',
                description: 'orderByWord',
                type: 'string',
                enum: ['section,number,room,square,floor,finishType,price']
            ),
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
            'houseNumber' => ['required', 'integer'],

            'orderBy' => ['sometimes', 'string', 'in:asc,desc'],
            'orderByWord' => ['sometimes', 'string', Rule::enum(ObjectSortEnum::class)],

            'filter' => ['sometimes', 'array'],
            'filter.*.id' => ['required'],
            'filter.*.value' => ['required'],

            'perPage' => ['sometimes'],
            'page' => ['sometimes']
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
