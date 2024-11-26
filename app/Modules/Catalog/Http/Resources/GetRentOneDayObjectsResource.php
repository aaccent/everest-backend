<?php

namespace App\Modules\Catalog\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use OpenApi\Attributes as OA;

class GetRentOneDayObjectsResource extends JsonResource
{
    #[OA\Schema(
        schema: 'GetRentOneDayObjectsResource',
        properties: [
            new OA\Property(
                property: 'total',
                description: 'Общее количество элементов',
                type: 'integer',
            ),
            new OA\Property(
                property: 'perPage',
                description: 'Количество элементов на странице',
                type: 'integer',
            ),
            new OA\Property(
                property: 'page',
                description: 'Текущая страница',
                type: 'integer',
            ),
            new OA\Property(
                property: 'objects',
                description: 'Объекты',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/ObjectResource"
                ),
            ),
        ]
    )]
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
