<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Http\Resources\ObjectResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class NewBuildingComplexDetailResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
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
                        type: 'string'),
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
                ],
                type: 'object'
            ),
            new OA\Property(
                property: 'objects',
                type: 'array',
                items: new OA\Items(ref: '#/components/schemas/ObjectResource')
            )
        ],
        type: 'object'
    )]
    public function toArray(Request $request): array
    {
        return [
            'breadcrumbs' => $this->breadcrumbs,
            'complex' => [
                'id' => $this->complex->id,
                'name' => $this->complex->name,
                'seoUrl' => $this->complex->code,
                'mainImg' => $this->complex->main_img,
                'description' => $this->complex->description,
                'developerLogo' => $this->complex->developer_logo,
                'presentationLink' => $this->complex->presentation_link,
            ],
            'objects' => ObjectResource::collection($this->complex->objects),
        ];
    }
}
