<?php

namespace App\Modules\Catalog\Http\Resources\Type;

use App\Modules\Catalog\Dto\CategoryWithSubCategoryDto;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Catalog\Http\Resources\Category\CategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class CategoryWithSubCategoriesResource extends JsonResource
{
    #[OA\Schema(
        schema: 'CategoryWithSubCategoriesResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'ID категории',
                type: 'integer'
            ),
            new OA\Property(
                property: 'name',
                description: 'Название',
                type: 'string'
            ),
            new OA\Property(
                property: 'description',
                description: 'Описание',
                type: 'string'
            ),
            new OA\Property(
                property: 'seoUrl',
                description: 'SEO URL',
                type: 'string'
            ),
            new OA\Property(
                property: 'type',
                description: 'Тип',
                type: 'string'
            ),
            new OA\Property(
                property: 'imageUrl',
                description: 'Ссылка на иконку',
                type: 'string',
                nullable: true
            ),
            new OA\Property(
                property: 'subCategories',
                description: 'Подкатегории',
                type: 'array',
                items: new OA\Items(
                    ref: '#/components/schemas/CategoryResource'
                )
            )
        ]
    )]
    public function toArray($request): array
    {
        /** @var CategoryWithSubCategoryDto $this */
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'seoUrl' => $this->seoUrl,
            'type' => $this->type->getStringValue(),
            'imageUrl' => !is_null($this->imagePath) ? Storage::disk('s3')->url($this->imagePath): null,
            'count' => CatalogHelper::getCountObjectByCategory($this->id),
            'subCategories' => CategoryResource::collection($this->subCategories),
        ];
    }
}
