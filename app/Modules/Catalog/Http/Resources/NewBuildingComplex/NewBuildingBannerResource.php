<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Tool\Dto\Banner\NewBuildingBannerDto;
use App\Modules\Tool\Helpers\S3Helper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;
class NewBuildingBannerResource extends JsonResource
{
    #[OA\Schema(
        schema: 'NewBuildingBannerResource',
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
                property: 'address',
                description: 'адрес ЖК',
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
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var NewBuildingBannerDto $this */

        return [
            'id' => $this->id,
            'name' => $this->name,
            'minPrice' => $this->minPrice,
            'address' => $this->address?? 'ул. Тестовая, д.5',
            'status' => $this->status,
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
            'seoUrl' => $this->code,
            'mainImg' => S3Helper::getUrl($this->main_img),
            'description' => $this->description,
            'developerLogo' => S3Helper::getUrl($this->developer_logo),
            'presentationLink' => S3Helper::getUrl($this->presentation_link),
        ];
    }
}
