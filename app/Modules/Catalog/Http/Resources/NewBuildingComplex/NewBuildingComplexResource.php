<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;


use App\Modules\Catalog\Dto\CatalogComplexesDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class NewBuildingComplexResource extends JsonResource
{
    #[OA\Schema(
        schema: 'NewBuildingComplexResource',
        properties: [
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
                    ref: "#/components/schemas/NewBuildingResource"
                ),
            ),
            new OA\Property(
                property: 'objects',
                description: 'Массив объектов (пустой)',
                type: 'array',
                items: new OA\Items(type: 'string')
            ),
            new OA\Property(
                property: 'total',
                description: 'Общее количество объектов',
                type: 'integer'
            ),
            new OA\Property(
                property: 'perPage',
                description: 'Количество объектов на странице',
                type: 'integer'
            ),
            new OA\Property(
                property: 'page',
                description: 'Номер текущей страницы',
                type: 'integer'
            )
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var CatalogComplexesDto $this */

        return [
            'id' => $this->type->id,
            'name' => $this->type->name,
            'seoUrl' => $this->type->seoUrl,
            'count' => count($this->categories),
            'description' => $this->type->description,
            'breadcrumbs' => $this->breadcrumbs,
            'categories' => NewBuildingResource::collection($this->categories),
            'objects' => [],
            'total' => $this->paginator ? $this->paginator->resource->total() : 0,
            'perPage' => $this->paginator ? $this->paginator->resource->perPage() : 0,
            'page' => $this->paginator ? $this->paginator->resource->currentPage() : 0
        ];
    }
}
