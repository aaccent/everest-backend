<?php

namespace App\Modules\Catalog\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class getNewBuildingComplexDetailObjectsResourceCollection extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'houseNumber' => (int)$this['houseNumber'],
            'objects' => ObjectResource::collection($this['objects'])
        ];
    }
}
