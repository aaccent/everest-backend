<?php

namespace App\Modules\Catalog\Http\Resources\Type;

use App\Modules\Catalog\Dto\Type\TypeDto;
use App\Modules\Catalog\Http\Resources\Category\CategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;


class TypeResource extends JsonResource
{
    #[OA\Schema(
        schema: 'TypeResource',
        properties: [
            new OA\Property(property: 'id', type: 'integer'),
            new OA\Property(property: 'iconPath',  type: 'string'),
            new OA\Property(property: 'name', type: 'string'),
            new OA\Property(property: 'code', type: 'string'),
            new OA\Property(
                property: 'subCategoryList',
                type: 'array',
                items: new OA\Items(ref: '#/components/schemas/CategoryResource')
            )
        ]
    )]
    public function toArray($request): array
    {
        /** @var TypeDto $this */

        return [
            'id' => $this->id,
            'iconPath' => $this->iconPath,
            'name' => $this->name,
            'code' => $this->seoTitle,
            'subCategoryList' => CategoryResource::collection($this->categories),
        ];
    }

}
