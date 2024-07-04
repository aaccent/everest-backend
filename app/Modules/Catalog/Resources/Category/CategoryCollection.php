<?php

namespace App\Modules\Catalog\Resources\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CategoryCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray(Request $request): array
    {
        return [
            'ok' => true,
            'data' => [
                'categories' => $this->collection,
            ],
        ];
    }
}
