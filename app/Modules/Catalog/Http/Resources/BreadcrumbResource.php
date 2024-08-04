<?php

namespace App\Modules\Catalog\Http\Resources;

use App\Modules\Catalog\Dto\BreadcrumbDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class BreadcrumbResource extends JsonResource
{
    #[OA\Schema(
        schema: 'BreadcrumbResource',
        properties: [
            new OA\Property(
                property: 'name',
                description: 'Название типа',
                type: 'string',
            ),
            new OA\Property(
                property: 'seo',
                description: 'код',
                type: 'string',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var BreadcrumbDto $this */

        return [
            'name' => $this->name,
            'seo' => $this->seo,
        ];
    }
}
