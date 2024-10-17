<?php

namespace App\Modules\Tool\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;


class CustomPaginatorResource extends JsonResource
{
    #[OA\Schema(
        schema: 'CustomPaginatorResource',
        properties: [
            new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Layout')),
            new OA\Property(property: 'firstPageUrl', type: 'string'),
            new OA\Property(property: 'from', type: 'integer'),
            new OA\Property(property: 'lastPage', type: 'integer'),
            new OA\Property(property: 'lastPageUrl', type: 'string'),
            new OA\Property(property: 'links', type: 'array', items: new OA\Items(ref: '#/components/schemas/Link')),
            new OA\Property(property: 'nextPageUrl', type: 'string', nullable: true),
            new OA\Property(property: 'path', type: 'string'),
            new OA\Property(property: 'perPage', type: 'integer'),
            new OA\Property(property: 'prevPageUrl', type: 'string', nullable: true),
            new OA\Property(property: 'to', type: 'integer'),
            new OA\Property(property: 'total', type: 'integer'),
        ]
    )]

    #[OA\Schema(
        schema: 'Layout',
        properties: [
            new OA\Property(property: 'name', type: 'string'),
            new OA\Property(property: 'typeOfLayoutId', type: 'integer'),
            new OA\Property(property: 'params', type: 'array', items: new OA\Items(type: 'string')),
            new OA\Property(property: 'count', type: 'integer'),
            new OA\Property(property: 'priceFrom', type: 'integer'),
            new OA\Property(property: 'filters', type: 'array', items: new OA\Items(ref: '#/components/schemas/Filter')),
            new OA\Property(property: 'address', type: 'string'),
            new OA\Property(property: 'image', type: 'string', format: 'uri'),
        ]
    )]

    #[OA\Schema(
        schema: 'Filter',
        properties: [
            new OA\Property(property: 'id', type: 'integer'),
            new OA\Property(property: 'value', type: 'array', items: new OA\Items(type: 'string')),
        ]
    )]

    #[OA\Schema(
        schema: 'Link',
        properties: [
            new OA\Property(property: 'url', type: 'string', nullable: true),
            new OA\Property(property: 'label', type: 'string'),
            new OA\Property(property: 'active', type: 'boolean'),
        ]
    )]
    public function toArray($request): array
    {
        return [
            'data' => $this->resource->items(),
            'firstPageUrl' => $this->resource->url(1),
            'from' => $this->resource->firstItem(),
            'lastPage' => $this->resource->lastPage(),
            'lastPageUrl' => $this->resource->url($this->resource->lastPage()),
            'links' => $this->linkCollection(),
            'nextPageUrl' => $this->resource->nextPageUrl(),
            'path' => $this->resource->path(),
            'perPage' => $this->resource->perPage(),
            'prevPageUrl' => $this->resource->previousPageUrl(),
            'to' => $this->resource->lastItem(),
            'total' => $this->resource->total(),
        ];
    }

    protected function linkCollection(): array
    {
        return [
            [
                'url' => $this->resource->previousPageUrl(),
                'label' => '&laquo; Previous',
                'active' => !($this->resource->currentPage() === 1),
            ],
            [
                'url' => $this->resource->url(1),
                'label' => '1',
                'active' => $this->resource->currentPage() === 1,
            ],
            [
                'url' => $this->resource->nextPageUrl(),
                'label' => 'Next &raquo;',
                'active' => $this->resource->currentPage() < $this->resource->lastPage(),
            ]
        ];
    }

}
