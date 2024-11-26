<?php

namespace App\Modules\Catalog\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

class GetRentOneDayObjectsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var LengthAwarePaginator $this */

        return [
            'objects' => ObjectResource::collection($this->items()),
            'total' => $this->total(),
            'perPage' => $this->perPage(),
            'page' => $this->currentPage(),
        ];
    }
}
