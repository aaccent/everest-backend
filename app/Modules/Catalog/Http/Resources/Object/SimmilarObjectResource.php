<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use App\Modules\Catalog\Dto\Object\SimmilarObjectDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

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
                property: 'description',
                description: 'Описание объекта',
                type: 'string',
            ),
            new OA\Property(
                property: 'mainImageUrl',
                description: 'URL главного изображения',
                type: 'string',
                nullable: true,
            ),
            new OA\Property(
                property: 'address',
                description: 'Адрес объекта',
                type: 'string',
                nullable: true,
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
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var SimmilarObjectDto $this */
        return [
            'id' => $this->id,
            'h1' => $this->h1,
            'name' => $this->name,
            'seoUrl' => $this->seoUrl,
            'type' => $this->type,
            'category' => $this->category,
            'description' => $this->description,
            'mainImageUrl' => !is_null($this->mainImagePath) ? Storage::disk('s3')->url($this->mainImagePath): null,
            'address' => $this->address,
            'text' => $this->text,
            'publicationTime' => $this->publicationTime,
            'priceForMeter' => $this->priceForMeter,
            'price' => $this->price,
        ];
    }
}
