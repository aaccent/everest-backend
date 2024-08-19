<?php

namespace App\Modules\Tool\Http\Resources;

use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Http\Resources\ObjectResource;
use App\Modules\Catalog\Http\Resources\Type\CategoryWithSubCategoriesResource;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class CategoryFieldResource extends JsonResource
{
    /**
     * @return array<string, int|boolean|JsonResource>
     */
    #[OA\Schema(
        schema: 'CategoryFieldResource',
        properties: [
            new OA\Property(
                property: 'name',
                description: 'Название группы фильтров',
                type: 'string',
            ),
            new OA\Property(
                property: 'filters',
                description: 'Фильтры',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/CustomFieldResource"
                ),
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var CategoryFieldDto $this */

        return [
            'name' => $this->name,
            'filters' => CustomFieldResource::collection($this->filters),
        ];
    }
}
