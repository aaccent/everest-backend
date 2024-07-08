<?php

namespace App\Modules\Catalog\Http\Resources\Type;

use App\Modules\Catalog\Http\Resources\Category\CategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;


class TypeResource extends JsonResource
{
    #[OA\Schema(
        schema: 'TypeResource',
        properties: [
            new OA\Property(property: 'id', type: 'integer'),
            new OA\Property(property: 'iconUrl',  type: 'string'),
            new OA\Property(property: 'title', type: 'string'),
            new OA\Property(property: 'seoUrl', type: 'string'),
            new OA\Property(
                property: 'subCategories',
                type: 'array',
                items: new OA\Items(ref: '#/components/schemas/CategoryResource')
            )
        ]
    )]
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'iconUrl' => $this->icon_url,
            'title' => $this->name,
            'seoUrl' => $this->getFullUrl(),
            'subCategories' => CategoryResource::collection($this->categories),
        ];
    }

    private function getFullUrl()
    {
        $url = $this->seo_url;
        $parent = $this->parentType;



        while ($parent) {
            $url = $parent->seo_url . '/' . $url;
            $parent = $parent->parent;
        }

        return $url;
    }

}
