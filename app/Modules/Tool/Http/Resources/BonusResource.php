<?php

namespace App\Modules\Tool\Http\Resources;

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
                property: 'photo_url',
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
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'photoUrl' => $this->photoUrl ? Storage::disk('s3')->url($this->photoUrl) : null,
            'title' => $this->title,
            'text' => $this->text,
        ];
    }
}
