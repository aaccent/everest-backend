<?php

namespace App\Modules\Tool\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CustomPaginatorResource extends JsonResource
{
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
