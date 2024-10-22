<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailBuildingProgressDateDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class GetNewBuildingComplexDetailBuildingProgressDateResource extends JsonResource
{
    #[OA\Schema(
        schema: 'GetNewBuildingComplexDetailBuildingProgressDateResource',
        properties: [
            new OA\Property(
                property: 'date',
                description: 'Дата',
                type: 'date',
            ),
            new OA\Property(
                property: 'image',
                description: 'Фотография',
                type: 'string',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var GetNewBuildingComplexDetailBuildingProgressDateDto $this */

        return [
            'dateFrom' => $this->dateFrom,
            'dateTo' => $this->dateTo,
        ];
    }
}
