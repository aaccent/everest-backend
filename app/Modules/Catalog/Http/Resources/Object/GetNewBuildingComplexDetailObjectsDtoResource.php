<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\NewBuilding\GetNewBuildingComplexDetailObjectsDto;
use App\Modules\Catalog\Helpers\CatalogHelper;
use App\Modules\Catalog\Services\ExampleService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use OpenApi\Attributes as OA;

class GetNewBuildingComplexDetailObjectsDtoResource extends JsonResource
{
    #[OA\Schema(
        schema: 'GetNewBuildingComplexDetailObjectsDtoResource',
        properties: [
            new OA\Property(
                property: 'id',
                type: 'integer',
            ),
            new OA\Property(
                property: 'square',
                type: 'integer',
            ),
            new OA\Property(
                property: 'room',
                type: 'integer',
            ),
            new OA\Property(
                property: 'floor',
                type: 'integer',
            ),
            new OA\Property(
                property: 'finishType',
                type: 'sting',
            ),
            new OA\Property(
                property: 'price',
                type: 'float',
            ),
            new OA\Property(
                property: 'section',
                type: 'integer',
            ),
            new OA\Property(
                property: 'flatNumber',
                type: 'integer',
            ),
            new OA\Property(
                property: 'address',
                type: 'string',
            ),
            new OA\Property(
                property: 'layoutUrl',
                type: 'string',
            ),
        ]
    )]
    public function toArray($request): array
    {
        $customField = app(ExampleService::class);

        /** @var GetNewBuildingComplexDetailObjectsDto $this */

        return [
            "id" => $this->id,
            "name" => $this->name,
            "complexName" => $this->complexName,
            "address" => $this->address,
            "seoUrl" => $this->seoUrl,
            "minArea" => $this->minArea,
            "typeObject" => $this->typeObject,
            "description" => $this->description,
            "isReserved" => false,
            "price" => $this->price,
            "priceDiscount" => $this->priceDiscount,
            "userId" => $this->userId,
            "gallery" => CatalogHelper::getGalleryByObjectId($this->id),
            "completionDate" => Carbon::now()->format('Y-m-d H:i:s'),
            "publicationTime" => $this->publicationTime,
            "tags" => $this->tags,
            "characteristics" => $customField->getShortCharacterisation($this->id),
            "latitude" => $this->latitude,
            "longitude" => $this->longitude,
        ];
    }
}
