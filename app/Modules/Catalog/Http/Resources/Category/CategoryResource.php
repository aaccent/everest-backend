<?php

namespace App\Modules\Catalog\Http\Resources\Category;

use App\Modules\Catalog\Dto\CategoryDto;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Tool\Helpers\S3Helper;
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
            new OA\Property( property: 'type',type: 'string'),
            new OA\Property(property: 'count', type: 'integer'),
        ],
        type: 'object'
    )]
    public function toArray($request): array
    {
        /** @var CategoryDto $this */
        return [
            'id' => $this->id,
            'imageUrl' => S3Helper::getUrl($this->iconPath),
            'name' => $this->name,
            'seoUrl' => $this->code,
            'type' => $this->typeId->getStringValue(),
            'count' => CatalogHelper::getCountObjectByCategory($this->id)
        ];
    }
}
