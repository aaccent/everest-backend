<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingBuildingProgressDto;
use App\Modules\System\Helpers\S3Helper;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;
use Illuminate\Http\Request;

class GetNewBuildingComplexDetailBuildingProgressResource extends JsonResource
{
    #[OA\Schema(
        schema: 'GetNewBuildingComplexDetailBuildingProgressResource',
        properties: [
            new OA\Property(
                property: 'date',
                description: 'Дата',
                type: 'date',
            ),
            new OA\Property(
                property: 'image',
                description: 'Фотография',
                type: 'string',
            ),
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var NewBuildingBuildingProgressDto $this */

        return [
            'date' => $this->date,
            'image' => S3Helper::getImage($this->imagePath),
        ];
    }
}
