<?php

namespace App\Modules\Tool\Http\Resources;

use App\Modules\System\Helpers\S3Helper;
use App\Modules\Tool\Dto\Bonus\BonusDTO;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;
class BonusResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    #[OA\Schema(
        schema: 'BonusResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'Уникальный идентификатор бонуса',
                type: 'integer'
            ),
            new OA\Property(
                property: 'photoPath',
                description: 'URL изображения бонуса',
                type: 'string',
                format: 'uri'
            ),
            new OA\Property(
                property: 'title',
                description: 'Заголовок бонуса',
                type: 'string'
            ),
            new OA\Property(
                property: 'text',
                description: 'Описание бонуса',
                type: 'string'
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var BonusDTO $this */

        return [
            'id' => $this->id,
            'photoPath' => S3Helper::getImage($this->photoPath),
            'title' => $this->title,
            'text' => $this->text,
        ];
    }
}
