<?php

namespace App\Modules\Catalog\Http\Requests;

use App\Modules\Tool\Dto\FilterCustomFieldDto;
use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

class CatalogRequest extends FormRequest
{

    /**
     * @return array<string, array<string>>
     */
    #[OA\Schema(
        schema: 'CatalogRequest',
        description: 'Запрос для каталога с возможностью фильтрации, сортировки и пагинации',
        properties: [
            new OA\Property(
                property: 'chainUrl',
                description: 'Ссылка на цепочку',
                type: 'string',
                example: "kvartiua"
            ),
            new OA\Property(
                property: 'rent',
                description: 'Флаг аренды (для вторичного жилья)',
                type: 'boolean',
                example: false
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
                example: 20
            ),
            new OA\Property(
                property: 'page',
                description: 'Номер текущей страницы',
                type: 'integer',
                example: 1
            ),
            new OA\Property(
                property: 'location',
                properties: [
                    new OA\Property(
                        property: 'center',
                        properties: [
                            new OA\Property(
                                property: 'latitude',
                                type: 'float'
                            ),
                            new OA\Property(
                                property: 'longitude',
                                type: 'float'
                            ),
                        ],
                    ),
                    new OA\Property(
                        property: 'radius',
                        type: 'float'
                    ),
                ],
            ),
            new OA\Property(
                property: 'complexSeo (для этого роута /api/v1/catalog/new-building})',
                description: 'код жк (для этого роута /api/v1/catalog/new-building)',
                type: 'string',
            ),
            new OA\Property(
                property: 'typeOfLayoutId',
                description: 'id типа планировки',
                type: 'integer',
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'chainUrl' => ['string'],

            'filter' => ['sometimes', 'array'],
            'filter.*.id' => ['required'],
            'filter.*.value' => ['required'],

            'rent' => ['sometimes', 'bool'],

            'sort' => ['sometimes', 'string'],
            'perPage' => ['sometimes', 'integer'],
            'page' => ['sometimes', 'integer'],

            'location' => ['sometimes', 'array'],
            'location.center.latitude' => ['required_with:location'],
            'location.center.longitude' => ['required_with:location'],
            'location.radius' => ['required_with:location'],

            'complexSeo' => ['sometimes', 'string'],
            'typeOfLayoutId' => ['sometimes', 'integer'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sort' => $this->input('sort', 'default'),
        ]);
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


