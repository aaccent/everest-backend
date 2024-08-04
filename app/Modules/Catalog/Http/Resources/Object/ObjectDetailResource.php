<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Dto\ObjectDetailPageDto;
use App\Modules\Catalog\Http\Resources\ObjectResource;
use App\Modules\Catalog\Http\Resources\Type\CategoryWithSubCategoriesResource;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class ObjectDetailResource extends JsonResource
{
    /**
     * @return array<string, int|boolean|JsonResource>
     */
    #[OA\Schema(
        schema: 'ObjectDetailResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'ID типа',
                type: 'string',
            ),
            new OA\Property(
                property: 'name',
                description: 'Название типа',
                type: 'string',
            ),
            new OA\Property(
                property: 'seoUrl',
                description: 'код',
                type: 'string',
            ),
            new OA\Property(
                property: 'description',
                description: 'описание',
                type: 'string',
            ),
            new OA\Property(
                property: 'breadcrumbs',
                description: 'Хлебные крошки',
                type: 'string',
            ),
            new OA\Property(
                property: 'categories',
                description: 'Категории',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/ObjectResource"
                ),
            ),
            new OA\Property(
                property: 'objects',
                description: 'Объекты',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/ObjectResource"
                ),
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var ObjectDetailPageDto $this */

        return [
            'id' => $this->type->id,
            'name' => $this->type->name,
            'seoUrl' => $this->type->seoUrl,
            'description' => $this->type->seoDescription,
            'breadcrumbs' => $this->breadcrumbs,
            'categories' => CategoryWithSubCategoriesResource::collection($this->categories),
            'objects' => ObjectResource::collection($this->objectList),
        ];
    }
}
