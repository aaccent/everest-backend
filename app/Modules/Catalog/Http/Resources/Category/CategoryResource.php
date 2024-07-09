<?php

namespace App\Modules\Catalog\Http\Resources\Category;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class CategoryResource extends JsonResource
{
    #[OA\Schema(
        schema: 'CategoryResource',
        properties: [
            new OA\Property(property: 'id', type: 'integer'),
            new OA\Property(property: 'name', type: 'string'),
            new OA\Property(property: 'seoUrl', type: 'string'),
            new OA\Property(property: 'iconUrl', type: 'string'),
        ],
        type: 'object'
    )]
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'seoUrl' => $this->seo_url,
            'iconUrl' => $this->icon_url,
        ];
    }
}
