<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;
use App\Modules\Catalog\Models\TypeOfLayout\TypeOfLayout;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TypeOfLayoutRepository implements TypeOfLayoutRepositoryContract
{
    public function getTypeOfLayouts(int $newBuildingId): array
    {
        return TypeOfLayout::query()
            ->withCount('objects')
            ->where('new_building_id', $newBuildingId)
            ->get()
            ->map(function (TypeOfLayout $typeOfLayout) {
                return [
                    "id" => $typeOfLayout->id,
                    "new_building_id" => $typeOfLayout->new_building_id,
                    "name" => $typeOfLayout->name,
                    "layout_path" => $typeOfLayout->layout_path,
                    "objects_count" => $typeOfLayout->objects_count
                ];
            })
            ->toArray();
    }

    public function getByIdImage(int $typeOfLayoutId): ?string
    {
        $typeOfLayout = TypeOfLayout::query()
            ->find($typeOfLayoutId);

        if (is_null($typeOfLayout)) {
            throw new ModelNotFoundException();
        }

        return $typeOfLayout?->layout_path;
    }
}
