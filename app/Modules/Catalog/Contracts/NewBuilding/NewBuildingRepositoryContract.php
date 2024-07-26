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

    public function getById(int $id): ?NewBuilding;
    public function getByCode(string $code): ?NewBuilding;
}
