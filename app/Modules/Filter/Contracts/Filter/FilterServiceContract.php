<?php

namespace App\Modules\Filter\Contracts\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;

interface FilterServiceContract
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @param array $categoryPath
     * @return CategoryFieldDto[]
     */
    public function getFilters(ObjectTypeEnum $objectTypeEnum, ?array $categoryPath, ?int $complexId): array;

    public function getMainFilters(ObjectTypeEnum $objectTypeEnum): array;

    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     */
    public function getObjectWithFilter(
        ?array                  $filters,
        SortFilterEnum          $sortType = SortFilterEnum::DEFAULT,
        CustomFieldInstanceEnum $customFieldInstanceEnum = CustomFieldInstanceEnum::OBJECT,
        bool                    $rent = false,
    );

    public function getComplexFilters(): array;

    public function getComplexDetailFilters(): array;

    public function getFilterBySlug(array $slugs): array;
}
