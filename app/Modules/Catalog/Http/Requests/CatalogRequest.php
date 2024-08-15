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

        $data = [];

        foreach ($filters as $filter) {
            $data[] = new FilterCustomFieldDto(
                customFieldId: $filter->cf_id,
                value: $filter->value
            );
        }

        return $data;
    }
}


