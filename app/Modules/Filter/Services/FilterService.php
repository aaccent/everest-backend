<?php

namespace App\Modules\Filter\Services;

use App\Modules\Catalog\Contracts\NewBuilding\ComplexRepositoryContract;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Filter\Contracts\CustomField\CustomFieldRepositoryContract;
use App\Modules\Filter\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Filter\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Filter\Contracts\Filter\FilterServiceContract;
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
        private ComplexRepositoryContract      $complexRepository
    )
    {
    }

    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getFilters(ObjectTypeEnum $objectTypeEnum, ?array $categoryPath, ?int $complexId): array
    {
        return $this->categoryFieldRepository->getCustomFieldByObjectType($objectTypeEnum, $complexId, $categoryPath[0]);
    }

    public function getMainFilters(ObjectTypeEnum $objectTypeEnum, ?string $complexSeo = null): array
    {
        $complexId = !is_null($complexSeo) ? $this->complexRepository->getByCode($complexSeo)->id : null;

        return $this->categoryFieldRepository->getMainCustomFieldByObjectType($objectTypeEnum, $complexId);
    }


    public function getComplexFilters(): array
    {
        return $this->categoryFieldRepository->getCustomFieldByComplex();
    }

    public function getComplexDetailFilters(): array
    {
        return $this->categoryFieldRepository->getComplexFiltersMain();
    }

    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     * @throws \Exception
     */
    public function getObjectWithFilter(
        ?array                  $filters,
        SortFilterEnum          $sortType = SortFilterEnum::DEFAULT,
        CustomFieldInstanceEnum $customFieldInstanceEnum = CustomFieldInstanceEnum::OBJECT,
        bool                    $rent = false,
    )
    {
        return $this->filterRepository->getObjectsByFilter($filters, $sortType, $customFieldInstanceEnum, $rent);

    }

}
