<?php

namespace App\Modules\Catalog\Http\Resources;

use App\Modules\System\Helpers\S3Helper;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class GalleryResource extends JsonResource
{
    public function toArray(Request $request): ?string
    {
        return S3Helper::getImage($this->imagePath);
    }
}
