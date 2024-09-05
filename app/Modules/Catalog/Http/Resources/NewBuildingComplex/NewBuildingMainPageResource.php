<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class NewBuildingMainPageResource extends JsonResource
{

    #[OA\Schema(
        schema: 'NewBuildingMainPageResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'id объекта',
                type: 'integer',
            ),
            new OA\Property(
                property: 'name',
                description: 'Название',
                type: 'string',
            ),
            new OA\Property(
                property: 'minPrice',
                description: 'минимальная цена квартиры в ЖК',
                type: 'float',
            ),
            new OA\Property(
                property: 'tags',
                description: 'Теги',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'id',
                            description: 'ID тега',
                            type: 'integer',
                        ),
                        new OA\Property(
                            property: 'name',
                            description: 'Название тега',
                            type: 'string',
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Property(
                property: 'status',
                description: 'Статус',
                type: 'string',
                format: 'date-time',
            ),
            new OA\Property(
                property: 'seoUrl',
                description: 'Код новостройки',
                type: 'string',
            ),
            new OA\Property(
                property: 'mainImg',
                description: 'Главное изображение',
                type: 'string',
            ),
            new OA\Property(
                property: 'description',
                description: 'Описание',
                type: 'string',
            ),
            new OA\Property(
                property: 'developerLogo',
                description: 'Логотип застройщика',
                type: 'string',
            ),
            new OA\Property(
                property: 'presentationLink',
                description: 'Ссылка на презентацию',
                type: 'string',
            ),
            new OA\Property(
                property: 'objectsType',
                type: 'array',
                items: new OA\Items(ref: '#/components/schemas/NewBuildingObjectTypeResource')
            )
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var NewBuildingDto $this */

        return [
            'id' => $this->id,
            'name' => $this->name,
            'minPrice' => 8500000,
            'tags' => [
                [
                    'id' => 1,
                    'name' => '🔥 tag test'
                ],
                [
                    'id' => 2,
                    'name' => '🔥 tag 2 test'
                ]
            ],
            'status' => now(),
            'seoUrl' => $this->code,
            'mainImg' => !is_null($this->main_img) ? Storage::disk('s3')->url($this->main_img) : null,
            'description' => $this->description,
            'developerLogo' => !is_null($this->developer_logo) ? Storage::disk('s3')->url($this->developer_logo) : null,
            'presentationLink' => !is_null($this->presentation_link) ? Storage::disk('s3')->url($this->presentation_link) : null,
            'objectsType' => NewBuildingObjectTypeResource::collection($this->objects),
        ];
    }
}
