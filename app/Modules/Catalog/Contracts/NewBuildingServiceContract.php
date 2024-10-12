<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use Illuminate\Http\JsonResponse;

interface NewBuildingServiceContract
{
    /**
     * @param string $complexSeo
     * @return GroupBylLayoutTypeDto[]
     */
    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo): array;

}
