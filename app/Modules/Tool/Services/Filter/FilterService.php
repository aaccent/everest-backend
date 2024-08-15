<?php

namespace App\Modules\Tool\Services\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Contracts\Filter\CategoryFieldRepositoryContact;
use App\Modules\Tool\Contracts\Filter\FilterRepositoryContract;
use App\Modules\Tool\Contracts\Filter\FilterServiceContract;
use App\Modules\Tool\Dto\FilterCustomFieldDto;

class FilterService implements FilterServiceContract
{
    public function __construct(
        private CategoryFieldRepositoryContact $categoryFieldRepository,
        private FilterRepositoryContract       $filterRepositoryContract,
    )
    {
    }

    public function getFilters()
    {
        return $this->categoryFieldRepository->getCustomFieldByObjectType(ObjectTypeEnum::SECONDARY);
    }


    /**
     * @param FilterCustomFieldDto[] $filters
     * @return void
     */
    public function getObjectWithFilter(array $filters)
    {
        return $this->filterRepositoryContract->getObjectsByFilter($filters);
    }
}
