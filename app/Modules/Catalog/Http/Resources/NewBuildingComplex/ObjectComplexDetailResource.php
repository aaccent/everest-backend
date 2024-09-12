<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\NewBuilding\ObjectComplexDetailFirstResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class ObjectComplexDetailResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    #[OA\Schema(
        schema: 'ObjectComplexDetailResource',
        properties: [
            new OA\Property(
                property: 'objects',
                description: 'Список объектов в ресурсах ObjectComplexDetailFirstResource',
                type: 'array',
                items: new OA\Items(
                    ref: '#/components/schemas/ObjectComplexDetailFirstResource'
                )
            )
        ],
        type: 'object'
    )]
    public function toArray(Request $request): array
    {
        $objects = collect($this->objects)->map(function ($objectData) {
            return is_array($objectData) ? (object) $objectData : $objectData;
        });

        return [
            'objects' => ObjectComplexDetailFirstResource::collection($objects),
        ];
    }
}
