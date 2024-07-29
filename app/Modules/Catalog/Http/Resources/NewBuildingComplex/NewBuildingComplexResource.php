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
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var CatalogComplexesDto $this */

        return [
            'breadcrumbs' => $this->breadcrumbs,
            'categories' => NewBuildingResource::collection($this->categories),
            'objects' => []
        ];
    }
}
