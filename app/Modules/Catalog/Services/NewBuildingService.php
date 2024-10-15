<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Contracts\NewBuildingServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;
use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use App\Modules\Tool\Contracts\Filter\FilterServiceContract;
use Illuminate\Pagination\LengthAwarePaginator;

class NewBuildingService implements NewBuildingServiceContract
{
    public function __construct(
        private NewBuildingRepositoryContract  $newBuildingRepository,
        private TypeOfLayoutRepositoryContract $typeOfLayoutRepository,
        private ObjectRepositoryContract       $objectRepository,
        private FilterServiceContract          $filterService,
    )
    {
    }


    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo, int $perPage, int $page, ?array $filters): LengthAwarePaginator
    {
        $objectIds = $this->filterService->getObjectWithFilter(
            filters: $filters
        )->pluck('id')->toArray();

        return $this->objectRepository->getNewBuildingComplexDetailLayoutTypes($complexSeo, $perPage, $page, $objectIds);
    }
}
