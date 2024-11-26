<?php

namespace App\Modules\Catalog\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetRentOneDayObjectsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'objects' => ObjectResource::collection($this->items),
            'total' => $this->total,
            'perPage' => $this->perPage,
            'page' => $this->page,
        ];
    }
}
