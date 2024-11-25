<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class ObjectPageResource extends JsonResource
{
    #[OA\Schema(
        schema: 'ObjectPageResource',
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
                property: 'description',
                description: 'Описание объекта',
                type: 'string',
            ),
            new OA\Property(
                property: 'address',
                description: 'Адрес объекта',
                type: 'string',
                nullable: true,
            ),
            new OA\Property(
                property: 'houseNumber',
                description: 'номер дома',
                type: 'integer',
            ),
            new OA\Property(
                property: 'seoDescription',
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
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var ObjectDetailDto $this */

        return [
            'id' => $this->id,
            'h1' => $this->h1,
            'name' => $this->name,
            'description' => $this->description,
            'address' => $this->address,
            'houseNumber' => $this->houseNumber,
            'seoDescription' => $this->seoDescription,
            'publicationTime' => $this->publicationTime,
            'priceForMeter' => $this->priceForMeter,
            'price' => $this->price,
        ];
    }
}
