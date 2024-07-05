<?php

namespace App\Modules\Catalog\Resources\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'icon_url' => $this->icon_url,
            'title' => $this->name,
            'code' => $this->type ? $this->type->name : null,
            'url' => $this->getFullUrl(),
            'subCategories' => CategoryResource::collection(
                $this->whenLoaded('children') ? $this->children->sortBy('name') : []
            ),
        ];
    }

    public static function collection($resource)
    {
        return $resource->map(function ($item) {
            return new CategoryResource($item);
        });
    }

    private function getFullUrl()
    {
        $url = $this->seo_url;
        $parent = $this->parent;

        while ($parent) {
            $url = $parent->seo_url . '/' . $url;
            $parent = $parent->parent;
        }

        return $url;
    }
}
