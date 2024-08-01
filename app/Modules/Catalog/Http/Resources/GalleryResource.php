<?php

namespace App\Modules\Catalog\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class GalleryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'imageUrl' => !is_null($this->imagePath) ? Storage::disk('s3')->url($this->imagePath): null,
        ];
    }
}
