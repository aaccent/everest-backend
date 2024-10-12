<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class GroupBylLayoutTypeResource extends JsonResource
{
    #[OA\Schema(
        schema: 'GroupBylLayoutTypeResource',
        properties: [
            new OA\Property(
                property: 'name',
                description: 'Названия типа',
                type: 'string',
            ),
            new OA\Property(
                property: 'typeOfLayoutId',
                description: 'id типа',
                type: 'integer',
            ),
            new OA\Property(
                property: 'objectCount',
                description: 'Количество объектов',
                type: 'integer',
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var GroupBylLayoutTypeDto $this */

        return [
            'name' => $this->name,
            'typeOfLayoutId' => $this->typeOfLayoutId,
            'characteristics' => $this->characteristics,
            'objectCount' => $this->objectCount
        ];
    }
}
