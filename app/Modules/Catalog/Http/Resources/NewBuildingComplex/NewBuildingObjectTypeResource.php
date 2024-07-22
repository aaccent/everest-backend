<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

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
                property: 'code',
                description: 'Код новостройки',
                type: 'string',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'minArea' => $this->min_area,
            'minPrice' => $this->price,
        ];
    }
}
