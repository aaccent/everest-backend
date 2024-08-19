<?php

namespace App\Modules\Tool\Services\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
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
        private FilterRepositoryContract       $filterRepositoryContract,
    )
    {
    }

    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getFilters(ObjectTypeEnum $objectTypeEnum): array
    {
        return $this->categoryFieldRepository->getCustomFieldByObjectType($objectTypeEnum);
    }

    public function getMainFilters(ObjectTypeEnum $objectTypeEnum): array
    {
        return $this->categoryFieldRepository->getMainCustomFieldByObjectType($objectTypeEnum);
    }


    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     */
    public function getObjectWithFilter(
        ?array $filters,
        SortFilterEnum  $sortType,
        CustomFieldInstanceEnum $customFieldInstanceEnum = CustomFieldInstanceEnum::OBJECT,
    )
    {
        return $this->filterRepositoryContract->getObjectsByFilter($filters,$sortType, $customFieldInstanceEnum);
    }
}
