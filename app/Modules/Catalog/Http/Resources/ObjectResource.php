<?php

namespace App\Modules\Catalog\Http\Resources;

use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Helpers\CategoryHelper;
use App\Modules\Catalog\Http\Resources\Category\CategoryResource;
use App\Modules\Catalog\Models\Category\Category;
use App\Modules\Catalog\Models\Object\ObjectCategory;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class ObjectResource extends JsonResource
{
    /**
     * @return array<string, int|boolean|JsonResource>
     */
    #[OA\Schema(
        schema: 'ObjectResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'id объекта',
                type: 'integer',
            ),
            new OA\Property(
                property: 'title',
                description: 'Название',
                type: 'string',
            ),
            new OA\Property(
                property: 'address',
                description: 'Адрес',
                type: 'string',
                nullable: true,
            ),
            new OA\Property(
                property: 'seoUrl',
                description: 'SEO URL',
                type: 'string',
                nullable: true,
            ),
            new OA\Property(
                property: 'minArea',
                description: 'Минимальная площадь (если есть)',
                type: 'float',
                nullable: true,
            ),
            new OA\Property(
                property: 'typeObject',
                description: 'Тип объекта',
                type: 'string',
            ),
            new OA\Property(
                property: 'description',
                description: 'Описание',
                type: 'string',
            ),
            new OA\Property(
                property: 'price',
                description: 'Цена',
                type: 'number',
                format: 'float',
            ),
            new OA\Property(
                property: 'priceDiscount',
                description: 'Цена со скидкой',
                type: 'number',
                format: 'float',
            ),
            new OA\Property(
                property: 'userId',
                description: 'ID пользователя',
                type: 'integer',
            ),
            new OA\Property(
                property: 'mainImageUrl',
                description: 'URL главного изображения',
                type: 'string',
                nullable: true,
            ),
            new OA\Property(
                property: 'publicationTime',
                description: 'Время публикации',
                type: 'string',
                format: 'date-time',
            ),
            new OA\Property(
                property: 'tags',
                description: 'теги',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'id',
                            description: 'id тега',
                            type: 'integer'
                        ),
                        new OA\Property(
                            property: 'name',
                            description: 'Название тега',
                            type: 'string',
                        ),
                    ]
                )
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var ObjectDto $this */
//        dd(ObjectCategory::where('object_id', $this->id))->get()->toArray();
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => null,
            'seoUrl' => $this->seoUrl,
            'minArea' => $this->minArea,
            'typeObject' => $this->typeObject->getStringValue(),
            'description' => $this->description,
            'price' => $this->price,
            'priceDiscount' => $this->priceDiscount,
            'userId' => $this->userId,
            'subCategory' => CategoryHelper::getCategoryByObjectId($this->id),
            'mainImageUrl' => !is_null($this->mainImagePath) ? Storage::disk('s3')->url($this->mainImagePath): null,
            'publicationTime' => $this->publicationTime,
            'tags' => [
                [
                    'id' => 1,
                    'name' => 'tag test'
                ],
                [
                    'id' => 2,
                    'name' => 'tag 2 test'
                ]
            ]
        ];
    }
}
