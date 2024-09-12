<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\Object\SimmilarObjectDto;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Catalog\Services\ExampleService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use OpenApi\Attributes as OA;

class SimmilarObjectResource extends JsonResource
{

    #[OA\Schema(
        schema: 'SimmilarObjectResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'ID объекта',
                type: 'integer',
            ),
            new OA\Property(
                property: 'h1',
                description: 'Заголовок страницы',
                type: 'string',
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
                property: 'typeObject',
                description: 'Тип объекта',
                type: 'string',
            ),
            new OA\Property(
                property: 'category',
                description: 'Категория объекта',
                type: 'string',
            ),
            new OA\Property(
                property: 'gallery',
                description: 'Галерея изображений объекта',
                properties: [
                    new OA\Property(
                        property: 'images',
                        description: 'Массив путей изображений',
                        type: 'array',
                        items: new OA\Items(
                            type: 'string',
                            format: 'url',
                        )
                    ),
                    new OA\Property(
                        property: 'count',
                        description: 'Количество изображений',
                        type: 'integer',
                    ),
                ],
                type: 'object'
            ),
            new OA\Property(
                property: 'description',
                description: 'Описание объекта',
                type: 'string',
            ),
            new OA\Property(
                property: 'text',
                description: 'Текстовое описание',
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
                property: 'priceForMeter',
                description: 'Цена за метр',
                type: 'number',
                format: 'float',
            ),
            new OA\Property(
                property: 'price',
                description: 'Цена',
                type: 'number',
                format: 'float',
            ),
            new OA\Property(
                property: 'characteristics',
                description: 'short characteristics',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        $customField = app(ExampleService::class);

        /** @var SimmilarObjectDto $this */
        return [
            'id' => $this->id,
            'h1' => $this->h1,
            'name' => $this->name,
            'address' => null,
            'seoUrl' => $this->seoUrl,
            'typeObject' => $this->type,
            'category' => $this->category,
            'description' => $this->description,
            'isReserved' => false,
            'text' => $this->text,
            'price' => $this->price,
            'priceForMeter' => $this->priceForMeter,
            'gallery' => CatalogHelper::getGalleryByObjectId($this->id, 4),
            'completionDate' => Carbon::now()->format('Y-m-d H:i:s'),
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
            ],
            'characteristics' => $customField->getShortCharacterisation($this->id)
        ];
    }
}
