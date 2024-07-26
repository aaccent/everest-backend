<?php

namespace App\Modules\Catalog\Repositories\NewBuilding;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use Exception;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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

    public function getById(int $newBuildingId): NewBuildingDto
    {
        $newBuilding = NewBuilding::query()
            ->where('id', '=', $newBuildingId)
            ->first();

        if (is_null($newBuilding)) {
            throw new NotFoundHttpException();
        }

        return $newBuilding->toDto();
    }

    public function getByCode(string $code): NewBuildingDto
    {
        $newBuilding = NewBuilding::query()
            ->where('code', '=', $code)
            ->first();

        if (is_null($newBuilding)) {
            throw new NotFoundHttpException();
        }

        return $newBuilding->toDto();
    }
}
