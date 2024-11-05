<?php

namespace App\Modules\Catalog\Http\Resources;

use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Catalog\Services\CustomFieldService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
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
                property: 'name',
                description: 'Название объекта',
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
                property: 'categoryObject',
                description: 'Категория объекта',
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
                property: 'latitude',
                type: 'float',
            ),
            new OA\Property(
                property: 'longitude',
                type: 'float',
            ),
            new OA\Property(
                property: 'publicationTime',
                description: 'Время публикации',
                type: 'string',
                format: 'date-time',
            ),
            new OA\Property(
                property: 'characteristics',
                description: 'short characteristics',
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
        $customField = app(CustomFieldService::class);
        /** @var ObjectDto $this */
        return [
            'id' => $this->id,
            'name' => $this->name,
            'complexName' => $this->complexName,
            'address' => null,
            'seoUrl' => $this->seoUrl,
            'minArea' => $this->minArea,
            'typeObject' => $this->typeObject->getStringValue(),
            'categoryObject' => $this->category,
            'description' => $this->description,
            'isReserved' => false,
            'price' => $this->price,
            'priceDiscount' => $this->priceDiscount,
            'userId' => $this->userId,
            'gallery' => CatalogHelper::getGalleryByObjectId($this->id),
            'completionDate' => Carbon::now()->format('Y-m-d H:i:s'),
            'publicationTime' => $this->publicationTime,
            'tags' => $this->tags,
            'characteristics' => $customField->getShortCharacterisation($this->id),// костыль
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];
    }
}
