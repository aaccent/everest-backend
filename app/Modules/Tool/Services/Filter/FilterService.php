<?php

namespace App\Modules\Tool\Services\Filter;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\NewBuilding\Complex;
use App\Modules\Catalog\Models\Object\ObjectModel;
use App\Modules\Tool\Contracts\CustomField\CustomFieldRepositoryContract;
use App\Modules\Tool\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Tool\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Tool\Contracts\Filter\FilterServiceContract;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Dto\FilterCustomFieldDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;
use App\Modules\Tool\Enum\Filter\SortFilterEnum;

class FilterService implements FilterServiceContract
{
    public function __construct(
        private CategoryFieldRepositoryContact $categoryFieldRepository,
        private FilterRepositoryContract       $filterRepository,
        private CustomFieldRepositoryContract  $customFieldRepository,
    )
    {
    }

    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getFilters(ObjectTypeEnum $objectTypeEnum, ?array $categoryPath): array
    {
        return $this->categoryFieldRepository->getCustomFieldByObjectType($objectTypeEnum, $categoryPath[0]);
    }

    public function getMainFilters(ObjectTypeEnum $objectTypeEnum): array
    {
        return $this->categoryFieldRepository->getMainCustomFieldByObjectType($objectTypeEnum);
    }


    public function getComplexFilters(): array
    {
        return $this->categoryFieldRepository->getComplexFilters();
    }

    public function getComplexDetailFilters(): array
    {
        $ids = $this->customFieldRepository->getComplexDetailFiltersIds();

        return $this->customFieldRepository->getComplexDetailFilters($ids);
    }


    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     * @throws \Exception
     */
    public function getObjectWithFilter(
        ?array                  $filters,
        ObjectTypeEnum          $objectTypeEnum,
        SortFilterEnum          $sortType = SortFilterEnum::DEFAULT,
        CustomFieldInstanceEnum $customFieldInstanceEnum = CustomFieldInstanceEnum::OBJECT,
        bool                    $rent = false,
    )
    {
        return $this->filterRepository->getObjectsByFilter($filters,$objectTypeEnum, $sortType, $customFieldInstanceEnum, $rent);

    }

}
