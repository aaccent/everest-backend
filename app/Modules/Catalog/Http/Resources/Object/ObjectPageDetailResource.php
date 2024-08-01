<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\ObjectDetailPageDto;
use App\Modules\Catalog\Http\Resources\BreadcrumbResourceCollection;
use App\Modules\Catalog\Http\Resources\GalleryResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ObjectPageDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var ObjectDetailPageDto $this */

        return [
            'breadcrumbs' => BreadcrumbResourceCollection::collection($this->breadcrumbs),
            'object' => ObjectPageResource::make($this->object),
            'gallery' => GalleryResource::collection($this->gallery),
            'characteristics' => $this->characteristics,
        ];
    }
}
