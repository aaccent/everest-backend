<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\NewBuilding\ComplexRepositoryContract;
use App\Modules\Catalog\Contracts\ComplexServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;
use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Contracts\Filter\FilterServiceContract;
use Illuminate\Pagination\LengthAwarePaginator;

class ComplexService implements ComplexServiceContract
{
    public function __construct(
        private ComplexRepositoryContract      $newBuildingRepository,
        private TypeOfLayoutRepositoryContract $typeOfLayoutRepository,
        private ObjectRepositoryContract       $objectRepository,
        private FilterServiceContract          $filterService,
    )
    {
    }


    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo, int $perPage, int $page, ?array $filters): LengthAwarePaginator
    {
        $objectIds = $this->filterService->getObjectWithFilter(
            filters: $filters,
            objectTypeEnum: ObjectTypeEnum::NEW_BUILDING,
        )->pluck('id')->toArray();

        return $this->objectRepository->getNewBuildingComplexDetailLayoutTypes($complexSeo, $perPage, $page, $objectIds);
    }
}
