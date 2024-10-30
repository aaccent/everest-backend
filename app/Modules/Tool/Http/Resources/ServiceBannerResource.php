<?php

namespace App\Modules\Tool\Http\Resources;

use App\Modules\System\Helpers\S3Helper;
use App\Modules\Tool\Dto\Banner\ServiceBannerDto;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class ServiceBannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param mixed $request
     * @return array
     */
    #[OA\Schema(
        schema: 'ServiceBannerResource',
        properties: [
            new OA\Property(
                property: 'title',
                description: 'Название сортировки',
                type: 'string',
            ),
            new OA\Property(
                property: 'text',
                description: 'Описание баннера',
                type: 'string',
            ),
            new OA\Property(
                property: 'image',
                description: 'URL изображения баннера',
                type: 'string',
                nullable: true
            ),
            new OA\Property(
                property: 'link',
                description: 'Ссылка для баннера',
                type: 'string',
            ),
            new OA\Property(
                property: 'tags',
                description: 'Ттеги',
                type: 'array',
                items: new OA\Items(type: 'string')
            ),
        ]
    )]
    public function toArray($request): array
    {
        /** @var ServiceBannerDto $this */

        return [
            'title' => $this->title,
            'text' => $this->text,
            'image' => S3Helper::getImage($this->image),
            'link' => $this->link,
            'tags' => $this->tags
        ];
    }
}
