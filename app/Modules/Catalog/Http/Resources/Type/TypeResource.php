<?php

namespace App\Modules\Catalog\Http\Resources\Type;

use App\Modules\Catalog\Http\Resources\Category\CategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TypeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'icon_url' => $this->icon_url,
            'title' => $this->name,
            'seo_url' => $this->getFullUrl(),
            'subCategories' => CategoryResource::collection($this->whenLoaded('categories')),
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
