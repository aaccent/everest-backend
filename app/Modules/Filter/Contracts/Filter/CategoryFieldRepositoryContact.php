<?php

namespace App\Modules\Filter\Contracts\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Tool\Dto\CustomField\CategoryFieldDto;
use App\Modules\Tool\Enum\Filter\CustomFieldInstanceEnum;

interface CategoryFieldRepositoryContact
{
    /**
     * @param ObjectTypeEnum $objectTypeEnum
     * @return CategoryFieldDto[]
     */
    public function getCustomFieldByObjectType(?ObjectTypeEnum $objectTypeEnum, ?int $complexId, ?string $categoryPath = null, CustomFieldInstanceEnum $instanceType = CustomFieldInstanceEnum::OBJECT): array;

    public function getMainCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum, ?int $complexId = null): array;

    public function getCustomFieldByComplex(): array;

    public function getComplexFiltersMain(): array;
}
