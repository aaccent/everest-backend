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
                property: 'filter',
                description: 'Фильтры',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'cf_id',
                            description: 'id кастомного поля',
                            type: 'integer'
                        ),
                        new OA\Property(
                            property: 'value',
                            description: 'Значение',
                            type: 'string'
                        ),
                    ],
                ))
        ]
    )]
    public function rules(): array
    {
        return [
            'chainUrl' => ['string'],
            'filter' => ['sometimes', 'array'],

            'filter.*.cf_id' => ['required'],
            'filter.*.value' => ['required'],
        ];
    }

    /**
     * @return FilterCustomFieldDto[]
     */
    public function toFilterDto(): array
    {
        $filters = $this->get('filter');

        if (is_null($filters)) {
            return [];
        }

        $data = [];

        foreach ($filters as $filter) {
            $data[] = new FilterCustomFieldDto(
                customFieldId: $filter['cf_id'],
                value: $filter['value']
            );
        }

        return $data;
    }
}


