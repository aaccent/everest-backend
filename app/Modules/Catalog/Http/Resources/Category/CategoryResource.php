<?php

namespace App\Modules\Catalog\Http\Resources\Category;

use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Helpers\CatalogHelper;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class CategoryResource extends JsonResource
{
    #[OA\Schema(
        schema: 'CategoryResource',
        properties: [
            new OA\Property(property: 'id', type: 'integer'),
            new OA\Property(property: 'imageUrl', type: 'string'),
            new OA\Property(property: 'name', type: 'string'),
            new OA\Property(property: 'seoUrl', type: 'string'),
            new OA\Property(property: 'count', type: 'integer'),
        ],
        type: 'object'
    )]
    public function toArray($request): array
    {
        /** @var CategoryDto $this */
        return [
            'id' => $this->id,
            'imageUrl' => !is_null($this->iconPath) ? Storage::disk('s3')->url($this->iconPath): null,
            'name' => $this->name,
            'seoUrl' => $this->code,
            'count' => CatalogHelper::getCountObjectByCategory($this->id)
        ];
    }
}
