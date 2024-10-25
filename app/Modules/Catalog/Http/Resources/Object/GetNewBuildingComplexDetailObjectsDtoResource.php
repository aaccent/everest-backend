<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailObjectsDto;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class GetNewBuildingComplexDetailObjectsDtoResource extends JsonResource
{
    #[OA\Schema(
        schema: 'GetNewBuildingComplexDetailObjectsDtoResource',
        properties: [
            new OA\Property(
                property: 'id',
                type: 'integer',
            ),
            new OA\Property(
                property: 'square',
                type: 'integer',
            ),
            new OA\Property(
                property: 'room',
                type: 'integer',
            ),
            new OA\Property(
                property: 'seoUrl',
                type: 'sting',
            ),
            new OA\Property(
                property: 'floor',
                type: 'integer',
            ),
            new OA\Property(
                property: 'finishType',
                type: 'sting',
            ),
            new OA\Property(
                property: 'price',
                type: 'float',
            ),
            new OA\Property(
                property: 'section',
                type: 'integer',
            ),
            new OA\Property(
                property: 'flatNumber',
                type: 'integer',
            ),
            new OA\Property(
                property: 'address',
                type: 'string',
            ),
            new OA\Property(
                property: 'layoutUrl',
                type: 'string',
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var GetNewBuildingComplexDetailObjectsDto $this */

        return [
            "id" => $this->id,
            "square" => $this->square,
            "room" => $this->room,
            "seoUrl" => $this->seoUrl,
            "floor" => "$this->floor/$this->floors",
            "finishType" => $this->finishType,
            "price" => $this->price,
            "section" => $this->section,
            "flatNumber" => $this->flatNumber,
            "address" => $this->address,
            "layoutUrl" => $this->layoutUrl,
        ];
    }
}
