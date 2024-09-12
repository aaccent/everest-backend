<?php

namespace App\Modules\Tool\Http\Resources;

use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Http\Resources\ObjectResource;
use App\Modules\Catalog\Http\Resources\Type\CategoryWithSubCategoriesResource;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\CustomField\CustomFieldFiltersDto;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class CustomFieldResource extends JsonResource
{
    /**
     * @return array<string, int|boolean|JsonResource>
     */
    #[OA\Schema(
        schema: 'CustomFieldResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'ID кастомного поля',
                type: 'string',
            ),
            new OA\Property(
                property: 'name',
                description: 'Название фильтра',
                type: 'string',
            ),
            new OA\Property(
                property: 'value',
                description: 'Значения',
            ),
            new OA\Property(
                property: 'prefix',
                description: 'префикс',
            ),
            new OA\Property(
                property: 'fieldType',
                description: 'типы полей',
                enum: [
                    'text',
                    'list',
                    'multilist',
                    'toggle',
                    'range',
                ]
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var CustomFieldFiltersDto $this */

        return [
            'id' => $this->id,
            'name' => $this->name,
            'fieldType' => $this->fieldType,
            'value' => $this->value,
            'prefix' => $this->prefix
        ];
    }
}
