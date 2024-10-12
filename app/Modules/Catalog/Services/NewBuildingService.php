<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Contracts\NewBuildingServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;
use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use Illuminate\Pagination\LengthAwarePaginator;

class NewBuildingService implements NewBuildingServiceContract
{
    public function __construct(
        private NewBuildingRepositoryContract  $newBuildingRepository,
        private TypeOfLayoutRepositoryContract $typeOfLayoutRepository,
        private ObjectRepositoryContract       $objectRepository,
    )
    {
    }


    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo, int $perPage, int $page): LengthAwarePaginator
    {
        return $this->objectRepository->getNewBuildingComplexDetailLayoutTypes($complexSeo, $perPage, $page);
    }
}
