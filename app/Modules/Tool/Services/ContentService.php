<?php

namespace App\Modules\Tool\Services;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\NewBuildingDto;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Tool\Contracts\Content\ContentServiceContract;

class ContentService implements ContentServiceContract
{
    public function __construct(
        public NewBuildingRepositoryContract $buildingRepository,
        public ObjectRepositoryContract      $objectRepository,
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

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array
    {
        return $this->objectRepository->getNewObjects();
    }

}
