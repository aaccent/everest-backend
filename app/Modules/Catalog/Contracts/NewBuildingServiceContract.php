<?php

namespace App\Modules\Catalog\Contracts;

use Illuminate\Http\JsonResponse;

interface NewBuildingServiceContract
{
    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo): array;

}
