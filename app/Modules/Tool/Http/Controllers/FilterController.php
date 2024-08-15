<?php

namespace App\Modules\Tool\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Tool\Contracts\Filter\FilterServiceContract;
use App\Modules\Tool\Models\CategoryFields\CategoryField;
use Illuminate\Http\JsonResponse;

class FilterController extends Controller
{
    public function __construct(
        private FilterServiceContract $filterService,
    )
    {
    }

    public function getFilters(string $objectTypeEnum): JsonResponse
    {
        $data = $this->filterService->getFilters();

        return $this->successResponse($data);
    }
}
