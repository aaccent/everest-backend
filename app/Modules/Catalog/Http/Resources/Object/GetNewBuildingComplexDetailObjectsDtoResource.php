<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailObjectsDto;
use Illuminate\Http\Resources\Json\JsonResource;

class GetNewBuildingComplexDetailObjectsDtoResource extends JsonResource
{
    public function toArray($request): array
    {
        /** @var GetNewBuildingComplexDetailObjectsDto $this */

        return [
            "id" => $this->id,
            "square" => $this->square,
            "room" => $this->room,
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
