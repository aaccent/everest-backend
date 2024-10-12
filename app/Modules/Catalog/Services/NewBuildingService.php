<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\NewBuilding\NewBuildingRepositoryContract;
use App\Modules\Catalog\Contracts\NewBuildingServiceContract;
use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Contracts\TypeOfLayoutRepositoryContract;

class NewBuildingService implements NewBuildingServiceContract
{
    public function __construct(
        private NewBuildingRepositoryContract  $newBuildingRepository,
        private TypeOfLayoutRepositoryContract $typeOfLayoutRepository,
        private ObjectRepositoryContract       $objectRepository,
    )
    {
    }

    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo): array
    {
        $newBuilding = $this->newBuildingRepository->getByCode($complexSeo);

        $ids = $this->typeOfLayoutRepository->getTypeOfLayouts($newBuilding->id);

        $data = $this->objectRepository->test($complexSeo);

        dd($data);

        return $this->newBuildingRepository();
    }
}
