<?php

namespace App\Modules\Catalog\Http\Resources\NewBuildingComplex;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingBuildingProgressDto;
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
            'image' => !is_null($this->imagePath) ? Storage::disk('s3')->url($this->imagePath) : null,
        ];
    }
}
