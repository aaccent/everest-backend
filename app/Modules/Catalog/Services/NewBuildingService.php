<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Contracts\NewBuildingServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;
use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;

class NewBuildingService implements NewBuildingServiceContract
{
    public function __construct(
        private NewBuildingRepositoryContract  $newBuildingRepository,
        private TypeOfLayoutRepositoryContract $typeOfLayoutRepository,
        private ObjectRepositoryContract       $objectRepository,
    )
    {
    }


    /**
     * @param string $complexSeo
     * @return GroupBylLayoutTypeDto[]
     */
    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo): array
    {
        return $this->objectRepository->getNewBuildingComplexDetailLayoutTypes($complexSeo);
    }
}
