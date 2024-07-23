<?php

namespace App\Modules\Tool\Services;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Dto\NewBuilding\NewBuildingDto;
use App\Modules\Tool\Contracts\Content\ContentServiceContract;

class ContentService implements ContentServiceContract
{
    public function __construct(
        public NewBuildingRepositoryContract $buildingRepository
    )
    {
    }

    /**
     * @return array<NewBuildingDto>
     */
    public function getNewBuildings(): array
    {
        return $this->buildingRepository->getToMainPage();
    }

}
