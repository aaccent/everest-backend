<?php

namespace App\Modules\Catalog\Repositories\NewBuilding;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;

class NewBuildingRepository implements NewBuildingRepositoryContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getToMainPage(): array
    {
        return NewBuilding::query()
            ->where('on_home_page', true)
            ->limit(5)
            ->with(['objects'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function (NewBuilding $newBuilding) {
                return $newBuilding->toDto();
            })
            ->toArray();
    }

    public function getById(int $id): ?NewBuilding
    {
        return NewBuilding::find($id);
    }

    public function getByCode(string $code): ?NewBuilding
    {
        return NewBuilding::where('code', $code)->first();
    }
}
