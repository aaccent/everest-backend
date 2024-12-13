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
                type: 'float',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var array $this */
        return [
            'name' => $this['custom_field_answer_id'],
            'minArea' => $this['min'],
            'minPrice' => $this['min_price'],
        ];
    }
}
