<?php

namespace App\Modules\Location\Http\Resources;

use App\Modules\Location\Dto\CityDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class CityResource extends JsonResource
{
    #[OA\Schema(
        schema: 'CityResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'id города',
                type: 'integer',
            ),
            new OA\Property(
                property: 'name',
                description: 'Название города',
                type: 'string',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var CityDto $this */
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
