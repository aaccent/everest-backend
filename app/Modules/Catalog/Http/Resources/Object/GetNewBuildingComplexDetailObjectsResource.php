<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailObjectsResponseDto;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class GetNewBuildingComplexDetailObjectsResource extends JsonResource
{
    #[OA\Schema(
        schema: 'GetNewBuildingComplexDetailObjectsResource',
        properties: [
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
            new OA\Property(
                property: 'objects',
                description: 'Объекты',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/GetNewBuildingComplexDetailObjectsDtoResource"
                ),
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var GetNewBuildingComplexDetailObjectsResponseDto $this */

        return [
            'objects' => GetNewBuildingComplexDetailObjectsDtoResource::collection($this->items),
            'total' => $this->total,
            'perPage' => $this->perPage,
            'page' => $this->page,
        ];
    }
}
