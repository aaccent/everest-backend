<?php

namespace App\Modules\Location\Http\Resources;

use App\Modules\Location\Dto\CityDto;
use App\Modules\Location\Dto\GetCountryWithCitiesDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class CountryWithCitiesResource extends JsonResource
{
    #[OA\Schema(
        schema: 'CountryWithCitiesResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'id страны',
                type: 'integer',
            ),
            new OA\Property(
                property: 'name',
                description: 'Название страны',
                type: 'string',
            ),
            new OA\Property(
                property: 'cities',
                description: 'Города',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'id',
                            description: 'id города',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'name',
                            description: 'Название города',
                            type: 'integer'
                        ),
                        new OA\Property(
                            property: 'latitude',
                            description: 'широта',
                            type: 'float'
                        ),
                        new OA\Property(
                            property: 'longitude',
                            description: 'долгота',
                            type: 'float'
                        ),
                    ],
                )
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var GetCountryWithCitiesDto $this */
        return [
            'id' => $this->country->id,
            'name' => $this->country->name,
            'slug' => $this->country->slug,
            'cities' => $this->cities
        ];
    }
}
