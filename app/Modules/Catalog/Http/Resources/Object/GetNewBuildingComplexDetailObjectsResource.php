<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailObjectsResponseDto;
use Illuminate\Http\Resources\Json\JsonResource;

class GetNewBuildingComplexDetailObjectsResource extends JsonResource
{
    public function toArray($request): array
    {
        /** @var GetNewBuildingComplexDetailObjectsResponseDto $this */

        return [
            'data' => GetNewBuildingComplexDetailObjectsDtoResource::collection($this->items),
            'total' => $this->total,
            'perPage' => $this->perPage,
            'page' => $this->page,
        ];
    }
}
