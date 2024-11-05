<?php

namespace App\Modules\Tool\Contracts\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\NewBuilding\Complex;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;
use Illuminate\Database\Eloquent\Model;

interface FilterServiceContract
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @param array $categoryPath
     * @return CategoryFieldDto[]
     */
    public function getFilters(ObjectTypeEnum $objectTypeEnum, ?array $categoryPath): array;

    public function getMainFilters(ObjectTypeEnum $objectTypeEnum): array;

    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     */
    public function getObjectWithFilter(
        ?array                  $filters,
        ObjectTypeEnum          $objectTypeEnum,
        SortFilterEnum          $sortType = SortFilterEnum::DEFAULT,
        CustomFieldInstanceEnum $customFieldInstanceEnum = CustomFieldInstanceEnum::OBJECT,
        bool                    $rent = false,
    );

    public function getComplexFilters(): array;

    public function getComplexDetailFilters(): array;
}
