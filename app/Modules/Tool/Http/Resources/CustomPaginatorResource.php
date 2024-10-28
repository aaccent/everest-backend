<?php

namespace App\Modules\Tool\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;


class CustomPaginatorResource extends JsonResource
{
    #[OA\Schema(
        schema: 'CustomPaginatorResource',
        description: 'Custom paginator resource containing pagination details',
        properties: [
            new OA\Property(
                property: 'total',
                description: 'Total number of items',
                type: 'integer'
            ),
            new OA\Property(
                property: 'perPage',
                description: 'Number of items per page',
                type: 'integer'
            ),
            new OA\Property(
                property: 'page',
                description: 'Current page number',
                type: 'integer'
            ),
        ]
    )]
    public function toArray($request): array
    {
        return [
            'data' => $this->resource->items(),
            'total' => $this->resource->total(),
            'perPage' => $this->resource->perPage(),
            'page' => $this->resource->currentPage(),
        ];
    }

}
