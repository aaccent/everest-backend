<?php

namespace App\Modules\Catalog\Http\Resources\Object;

use App\Modules\Catalog\Dto\Object\ObjectDetailDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ObjectPageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var ObjectDetailDto $this */

        return [
            'id' => $this->id,
            'h1' => $this->h1,
            'name' => $this->name,
            'description' => $this->description,
            'mainImageUrl' => !is_null($this->mainImagePath) ? Storage::disk('s3')->url($this->mainImagePath): null,
            'address' => $this->address,
            'text' => $this->text,
            'publicationTime' => $this->publicationTime,
            'priceForMeter' => $this->priceForMeter,
        ];
    }
}
