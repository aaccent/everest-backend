<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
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
                property: 'code',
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
            'code' => $this->code,
            'mainImg' => $this->main_img,
            'description' => $this->description,
            'developerLogo' => $this->developer_logo,
            'presentationLink' => $this->presentation_link,
            'objectsType' => NewBuildingObjectTypeResource::collection($this->objects),
        ];
    }
}
