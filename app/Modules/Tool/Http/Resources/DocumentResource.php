<?php

namespace App\Modules\Tool\Http\Resources;

use App\Modules\Tool\Dto\DocumentDto\DocumentDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;
use App\Modules\Tool\Helpers\S3FileToDownload;

class DocumentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    #[OA\Schema(
        schema: 'DocumentResource',
        properties: [
            new OA\Property(
                property: 'id',
                description: 'Уникальный идентификатор документа',
                type: 'integer',
            ),
            new OA\Property(
                property: 'title',
                description: 'Название документа',
                type: 'string'
            ),
            new OA\Property(
                property: 'size',
                description: 'Размер документа',
                type: 'string'
            ),
            new OA\Property(
                property: 'format',
                description: 'Формат документа',
                type: 'string'
            ),
            new OA\Property(
                property: 'filePath',
                description: 'Путь к файлу документа',
                type: 'string',
                format: 'uri'
            )
        ]
    )]
    public function toArray(Request $request): array
    {
        /** @var DocumentDto $this ->resource */

        return [
            'id' => $this->id,
            'title' => $this->title,
            'size' => $this->size,
            'format' => $this->format,
            'filePath' => $this->filePath ? S3FileToDownload::generatePresignedUrl( $this->title, $this->filePath) : null,
        ];
    }
}
