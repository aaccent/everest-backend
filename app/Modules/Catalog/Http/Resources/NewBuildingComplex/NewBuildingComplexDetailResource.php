<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingComplexDetailDTO;
use App\Modules\Catalog\Dto\NewBuilding\ObjectComplexDetailFirstResource;
use App\Modules\Catalog\Http\Resources\ObjectResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class NewBuildingComplexDetailResource extends JsonResource
{
    /**
     * @param Request $request
     * @return array
     */
    #[OA\Schema(
        schema: 'NewBuildingComplexDetailResource',
        properties: [
            new OA\Property(
                property: 'breadcrumbs',
                description: 'Хлебные крошки',
                type: 'string'
            ),
            new OA\Property(
                property: 'complex',
                properties: [
                    new OA\Property(
                        property: 'id',
                        description: 'ID жилого комплекса',
                        type: 'integer'),
                    new OA\Property(
                        property: 'name',
                        description: 'Название жилого комплекса',
                        type: 'string'
                    ),
                    new OA\Property(
                        property: 'h1',
                        description: 'h1',
                        type: 'string',
                        nullable: true
                    ),
                    new OA\Property(
                        property: 'text',
                        description: 'текст',
                        type: 'string',
                        nullable: true
                    ),
                    new OA\Property(
                        property: 'title',
                        description: 'title',
                        type: 'string',
                        nullable: true
                    ),
                    new OA\Property(property: 'seoUrl',
                        description: 'SEO URL жилого комплекса',
                        type: 'string'),
                    new OA\Property(
                        property: 'mainImg',
                        description: 'Главное изображение жилого комплекса',
                        type: 'string'),
                    new OA\Property(
                        property: 'description',
                        description: 'Описание жилого комплекса',
                        type: 'string'),
                    new OA\Property(
                        property: 'developerLogo',
                        description: 'Логотип застройщика',
                        type: 'string'),
                    new OA\Property(
                        property: 'presentationLink',
                        description: 'Ссылка на презентацию',
                        type: 'string'),
                    new OA\Property(
                        property: 'minPrice',
                        description: 'Минимальная цена жилого комплекса',
                        type: 'number',
                        format: 'float',
                        nullable: true
                    ),
                    new OA\Property(
                        property: 'latitude',
                        description: 'Широта расположения',
                        type: 'number',
                        format: 'float',
                        nullable: true
                    ),
                    new OA\Property(
                        property: 'longitude',
                        description: 'Долгота расположения',
                        type: 'number',
                        format: 'float',
                        nullable: true
                    ),
                    new OA\Property(
                        property: 'status',
                        description: 'Статус жилого комплекса (например, в продаже, продан и т.д.)',
                        type: 'string'
                    ),
                    new OA\Property(
                        property: 'genPlanImg',
                        description: 'Изображение генплана проекта',
                        type: 'string'),
                ],
                type: 'object'
            ),
            new OA\Property(
                property: 'characteristics',
                type: 'array',
                items: new OA\Items(
                    properties: [
                        new OA\Property(
                            property: 'name',
                            description: 'Название вложенной характеристики',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'value',
                            description: 'Значение вложенной характеристики',
                            type: 'string'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OA\Property(
                property: 'gallery',
                description: 'Галерея изображений ЖК',
                type: 'array',
                items: new OA\Items(
                    description: 'Список путей к изображениям в галерее',
                    type: 'string'
                )
            ),
            new OA\Property(
                property: 'objects',
                type: 'array',
                items: new OA\Items(ref: '#/components/schemas/ObjectComplexDetailResource')
            ),
            new OA\Property(
                property: 'houseNumbers',
                description: 'номера домов'
            ),

        ],
        type: 'object'
    )]
    public function toArray(Request $request): array
    {
        /** @var NewBuildingComplexDetailDTO $this */
        return [
            'breadcrumbs' => $this->breadcrumbs,
            'complex' => [
                'id' => $this->complex->id,
                'name' => $this->complex->name,
                'title' => $this->complex->title,
                'h1' => $this->complex->h1,
                'text' => $this->complex->text,
                'address' => $this->complex->address,
                'seoUrl' => $this->complex->code,
                'mainImg' => !is_null($this->complex->main_img) ? Storage::disk('s3')->url($this->complex->main_img) : null,
                'description' => $this->complex->description,
                'developerLogo' => !is_null($this->complex->developerLogo) ? Storage::disk('s3')->url($this->complex->developerLogo) : null,
                'presentationLink' => !is_null($this->complex->presentationLink) ? Storage::disk('s3')->url($this->complex->presentationLink) : null,
                'characteristics' => $this->characteristics,
                'minPrice' => $this->complex->minPrice,
                'latitude' => $this->complex->latitude,
                'longitude' => $this->complex->longitude,
                'status' => $this->complex->status,
                'genPlanImg' => !is_null($this->complex->genPlanImg) ? Storage::disk('s3')->url($this->complex->genPlanImg) : null,
            ],
            'gallery' => $this->complex->gallery,
//            'objects' => ObjectComplexDetailResource::collection($this->objects),
            'houseNumbers' => $this->houseNumbers
        ];
    }
}
