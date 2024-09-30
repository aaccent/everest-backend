<?php

namespace App\Modules\Catalog\Contracts\NewBuilding;

use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;

interface NewBuildingRepositoryContract
{
    /**
     * @return array<NewBuildingDto>
     */
    public function getToMainPage(): array;
    public function getToBannerCatalogPage(): array;
    public function getById(int $newBuildingId): NewBuildingDto;
    public function getByCode(string $code): NewBuildingDto;

    public function getObjectsByNewBuildingId(int $newBuildingId): array;

    public function newBuildingsObjects(array $ids): array;

    public function getNewBuildingObjectIds(int $newBuildingId): array;

    public function getComplexCharacteristics(int $complexId): array;
}
