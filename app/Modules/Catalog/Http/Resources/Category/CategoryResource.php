<?php

namespace App\Modules\Catalog\Http\Resources\Category;

use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Helpers\CatalogHelper;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class CategoryResource extends JsonResource
{
    #[OA\Schema(
        schema: 'CategoryResource',
        properties: [
            new OA\Property(property: 'id', type: 'integer'),
            new OA\Property(property: 'iconPath', type: 'string'),
            new OA\Property(property: 'name', type: 'string'),
            new OA\Property(property: 'code', type: 'string'),
            new OA\Property(property: 'count', type: 'integer'),
        ],
        type: 'object'
    )]
    public function toArray($request): array
    {
        /** @var CategoryDto $this */
        return [
            'id' => $this->id,
            'iconPath' => $this->iconPath,
            'name' => $this->name,
            'code' => $this->code,
            'count' => CatalogHelper::getCountCategories($this->id)
        ];
    }
}
