<?php

namespace App\Modules\Tool\Http\Resources;

use App\Modules\Tool\Dto\ExclusiveOffer\ExclusiveOfferDTO;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class ExclusiveOfferResource extends JsonResource
{
    #[OA\Schema(
        schema: 'ExclusiveOfferResource',
        properties: [
            new OA\Property(
                property: 'title',
                description: 'Заголовок',
                type: 'string',
                example: 'Эксклюзивные предложения'
            ),
            new OA\Property(
                property: 'items',
                description: 'Массив элементов',
                type: 'array',
                items: new OA\Items(ref: '#/components/schemas/ExclusiveOfferItemResource')
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var ExclusiveOfferDTO $this */

        return [
            'title' => $this->title,
            'items' => ExclusiveOfferItemResource::collection(collect($this->items))
        ];
    }
}
