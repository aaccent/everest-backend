<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class NewBuildingResource extends JsonResource
{

    #[OA\Schema(
        schema: 'NewBuildingResource',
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
                property: 'objectsType',
                description: 'Типы объектов',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/NewBuildingResource"
                ),
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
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
