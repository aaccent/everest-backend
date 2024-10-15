<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\Object\GroupBylLayoutTypeDto;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

interface NewBuildingServiceContract
{
    public function getNewBuildingComplexDetailLayoutTypes(string $complexSeo, int $perPage, int $page, ?array $filters): LengthAwarePaginator;

}
