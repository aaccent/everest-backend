<?php

namespace App\Modules\Tool\Http\Resources;

use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Http\Resources\ObjectResource;
use App\Modules\Catalog\Http\Resources\Type\CategoryWithSubCategoriesResource;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\FilterDto;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class FilterResource extends JsonResource
{
    /**
     * @return array<string, int|boolean|JsonResource>
     */
    #[OA\Schema(
        schema: 'FilterResource',
        properties: [
            new OA\Property(
                property: 'filters',
                description: 'Фильтры',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/CustomFieldResource"
                ),
            ),
            new OA\Property(
                property: 'sorts',
                description: 'Сортировка',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/SortResource"
                ),
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var FilterDto $this */

        return [
            'filters' => CategoryFieldResource::collection($this->filters),
            'sorts' => SortResource::collection(SortFilterEnum::cases())
        ];
    }
}
