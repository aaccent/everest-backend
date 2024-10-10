<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;
use App\Modules\Catalog\Models\TypeOfLayout\TypeOfLayout;

class TypeOfLayoutRepository implements TypeOfLayoutRepositoryContract
{
    public function getTypeOfLayouts(int $newBuildingId): array
    {
        return TypeOfLayout::query()
            ->withCount('objects')
            ->where('new_building_id', $newBuildingId)
            ->get()
            ->pluck('id')
            ->toArray();
    }
}
