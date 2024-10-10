<?php

namespace App\Modules\Tool\Http\Resources;

use App\Modules\Tool\Dto\ExclusiveOffer\ExclusiveOfferItemDTO;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

class ExclusiveOfferItemResource extends JsonResource
{
    #[OA\Schema(
        schema: 'ExclusiveOfferItemResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'Идентификатор элемента',
                type: 'integer',
                example: 1
            ),
            new OA\Property(
                property: 'title',
                description: 'Заголовок элемента предложения',
                type: 'string',
                example: 'Предложение 1'
            ),
            new OA\Property(
                property: 'text',
                description: 'Текст элемента предложения',
                type: 'string',
                example: 'Описание предложения 1'
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var ExclusiveOfferItemDTO $this */

        return [
            'id' => $this->id,
            'title' => $this->title,
            'text' => $this->text,
        ];
    }
}
