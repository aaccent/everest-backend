<?php

namespace App\Modules\Catalog\Http\Resources\Category;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'seo_url' => $this->getFullUrl(),
            'icon_url' => $this->icon_url,

        ];
    }

    private function getFullUrl()
    {
        $url = $this->seo_url;
        $parent = $this->parentType;

        while ($parent) {
            $url = $parent->seo_url . '/' . $url;
            $parent = $parent->parentType;
        }

        return $url;
    }
}
