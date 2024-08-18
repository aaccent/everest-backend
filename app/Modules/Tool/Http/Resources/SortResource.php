<?php

namespace App\Modules\Tool\Http\Resources;

use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Http\Resources\ObjectResource;
use App\Modules\Catalog\Http\Resources\Type\CategoryWithSubCategoriesResource;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class SortResource extends JsonResource
{
    /**
     * @return array<string, int|boolean|JsonResource>
     */
    #[OA\Schema(
        schema: 'SortResource',
        properties: [
            new OA\Property(
                property: 'name',
                description: 'Название сортировки',
                type: 'string',
            ),
            new OA\Property(
                property: 'value',
                description: 'значения',
                type: 'string',
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var SortFilterEnum $this */

        return [
            'name' => $this->getLabel(),
            'value' => $this->value,
        ];
    }
}
