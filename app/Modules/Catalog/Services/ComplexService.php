<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\NewBuilding\ComplexRepositoryContract;
use App\Modules\Catalog\Contracts\ComplexServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;
use App\Modules\Filter\Contracts\Filter\FilterServiceContract;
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
        $complex = $this->newBuildingRepository->getById($complexSeo);

        $objectIds = $this->filterService->getObjectWithFilter(
            filters: $filters
        )->pluck('id')->toArray();

        return $this->objectRepository->getComplexDetailLayoutTypes($complex->id, $perPage, $page, $objectIds);
    }
}
