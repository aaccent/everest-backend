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
        properties: [
            new OA\Property(
                property: 'chainUrl',
                description: 'Ссылка',
                type: 'string',
            ),
            new OA\Property(
                property: 'rent',
                description: 'аренда',
                type: 'boolean',
            ),
            new OA\Property(
                property: 'filter',
                description: 'Фильтры',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'id',
                            description: 'id кастомного поля',
                            type: 'integer'
                        ),
                        new OA\Property(
                            property: 'value',
                            description: 'Значение',
                            type: 'string'
                        ),
                    ],
                )
            ),
            new OA\Property(
                property: 'sort',
                description: 'Сортировка',
                type: 'string',
                enum: [
                    'default',
                    'popularity',
                    'date',
                    'expensive_first',
                    'cheap_first',
                    'price_per_m2_expensive_first',
                    'price_per_m2_cheap_first'
                ]
            ),
        ]
    )]
    public function rules(): array
    {
        return [
            'chainUrl' => ['string'],

            'filter' => ['sometimes', 'string'],
//            'filter.*.cf_id' => ['required'],
//            'filter.*.value' => ['required'],

            'rent' => ['sometimes', 'bool'],

            'sort' => ['sometimes', 'string'],
            'perPage' => ['sometimes', 'integer'],
            'page' => ['sometimes', 'integer']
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

        $filtersArray = json_decode(base64_decode($filtersRequest));

        if (!is_array($filtersArray)) {
            return [];
        }

        $data = [];

        foreach ($filtersArray as $filter) {
            $data[] = new FilterCustomFieldDto(
                customFieldId: $filter->id,
                value: $filter->value
            );
        }

        return $data;
    }
}


