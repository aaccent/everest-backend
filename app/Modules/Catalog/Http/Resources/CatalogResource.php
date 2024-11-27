<?php

namespace App\Modules\Catalog\Http\Resources;

use App\Modules\Catalog\Dto\CatalogDto;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Catalog\Http\Resources\Type\CategoryWithSubCategoriesResource;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class CatalogResource extends JsonResource
{
    /**
     * @return array<string, int|boolean|JsonResource>
     */
    #[OA\Schema(
        schema: 'CatalogResource',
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
                property: 'count',
                description: 'счетчик',
                type: 'integer',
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
            new OA\Property(
                property: 'total',
                description: 'Общее количество элементов',
                type: 'integer',
            ),
            new OA\Property(
                property: 'perPage',
                description: 'Количество элементов на странице',
                type: 'integer',
            ),
            new OA\Property(
                property: 'page',
                description: 'Текущая страница',
                type: 'integer',
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var CatalogDto $this */
        return [
            'id' => $this->type->id,
            'name' => $this->type->name,
            'seoUrl' => $this->type->seoUrl,
            'count' => count($this->objectList),
            'description' => $this->type->description,
            'breadcrumbs' => $this->breadcrumbs,
            'categories' => CategoryWithSubCategoriesResource::collection($this->categories),
            'objects' => ObjectResource::collection($this->objectList),
//            'total' => CatalogHelper::getCountByArray($this->categories),
            'total' => $this->total,
            'perPage' => $this->perPage,
            'page' => $this->page
        ];
    }
}
