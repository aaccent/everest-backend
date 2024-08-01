<?php

namespace App\Modules\Catalog\Http\Resources;

use App\Modules\Catalog\Dto\BreadcrumbDto;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BreadcrumbResourceCollection extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var BreadcrumbDto $this */

        return [
            'name' => $this->name,
            'seo' => $this->seo,
        ];
    }
}
