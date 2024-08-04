<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\ObjectDetailPageDto;
use App\Modules\Catalog\Http\Resources\BreadcrumbResource;
use App\Modules\Catalog\Http\Resources\GalleryResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class ObjectPageDetailResource extends JsonResource
{
    #[OA\Schema(
        schema: 'ObjectPageDetailResource',
        properties: [
            new OA\Property(
                property: 'breadcrumbs',
                description: 'Хлебные крошки',
                type: 'array',
                items: new OA\Items(
                    ref: '#/components/schemas/BreadcrumbResource'
                )
            ),
            new OA\Property(
                property: 'object',
                description: 'Объекты',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/ObjectPageResource"
                ),
            ),
            new OA\Property(
                property: 'gallery',
                description: 'Галерея',
                type: 'array',
                items: new OA\Items(
                    ref: "#/components/schemas/GalleryResource"
                ),
            ),
            new OA\Property(
                property: 'characteristics',
                description: 'Харектеристкиа',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var ObjectDetailPageDto $this */

        return [
            'breadcrumbs' => BreadcrumbResource::collection($this->breadcrumbs),
            'object' => ObjectPageResource::make($this->object),
            'gallery' => GalleryResource::collection($this->gallery),
            'characteristics' => $this->characteristics,
        ];
    }
}
