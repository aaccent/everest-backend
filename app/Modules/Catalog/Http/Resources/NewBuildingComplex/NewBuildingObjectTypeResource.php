<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\ObjectDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;
class NewBuildingObjectTypeResource extends JsonResource
{
    #[OA\Schema(
        schema: 'NewBuildingObjectTypeResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'id объекта',
                type: 'integer',
            ),
            new OA\Property(
                property: 'name',
                description: 'Название',
                type: 'string',
            ),
            new OA\Property(
                property: 'minArea',
                type: 'string',
            ),
            new OA\Property(
                property: 'minPrice',
                type: 'string',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var ObjectDto $this */
        return [
            'id' => $this->id,
            'name' => $this->name,
            'minArea' => $this->minArea,
            'minPrice' => $this->price,
        ];
    }
}
