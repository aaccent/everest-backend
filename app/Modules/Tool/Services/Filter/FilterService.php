<?php

namespace App\Modules\Tool\Services\Filter;

use App\Modules\Catalog\Contracts\CategoryRepositoryContract;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\NewBuilding\NewBuilding;
use App\Modules\Catalog\Models\Object\ObjectModel;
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
    )
    {
    }

    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getFilters(ObjectTypeEnum $objectTypeEnum, ?array $categoryPath, bool $rent): array
    {
        return $this->categoryFieldRepository->getCustomFieldByObjectType($objectTypeEnum, $rent, $categoryPath[0]);
    }

    public function getMainFilters(ObjectTypeEnum $objectTypeEnum): array
    {
        return $this->categoryFieldRepository->getMainCustomFieldByObjectType($objectTypeEnum);
    }


    public function getComplexFilters(): array
    {
        return $this->categoryFieldRepository->getComplexFilters();
    }


    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     * @throws \Exception
     */
    public function getObjectWithFilter(
        ?array                  $filters,
        SortFilterEnum          $sortType,
        CustomFieldInstanceEnum $customFieldInstanceEnum = CustomFieldInstanceEnum::OBJECT,
        bool                    $rent = false,
    )
    {
        $objects = $this->filterRepository->getObjectsByFilter($filters, $sortType, $customFieldInstanceEnum, $rent);

        if ($objects->isNotEmpty()) {

            $object = $objects->first();

            if ($object instanceof ObjectModel || $object instanceof NewBuilding) {
                return $object;
            }

            throw new \Exception('Возвращённый объект имеет недопустимый тип. Ожидаемые типы: ObjectModel или NewBuilding.');
        }

        throw new \Exception('Объекты не найдены с использованием предоставленного фильтра.');
    }

}
