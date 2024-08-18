<?php

namespace App\Modules\Tool\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Contracts\Filter\FilterServiceContract;
use App\Modules\Tool\Http\Resources\CategoryFieldResource;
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
        $type = ObjectTypeEnum::getEnumByStringValue($objectTypeEnum);

        $data = $this->filterService->getFilters($type);

        return $this->successResponse(CategoryFieldResource::collection($data));
    }
}
