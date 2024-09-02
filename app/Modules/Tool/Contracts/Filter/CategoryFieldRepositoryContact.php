<?php

namespace App\Modules\Tool\Contracts\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;

interface CategoryFieldRepositoryContact
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum, bool $rent = false, ?string $categoryPath = null): array;

    public function getMainCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum): array;
}
