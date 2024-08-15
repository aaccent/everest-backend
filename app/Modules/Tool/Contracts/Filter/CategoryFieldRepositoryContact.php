<?php

namespace App\Modules\Tool\Contracts\Filter;

use App\Modules\Catalog\Enums\ObjectTypeEnum;

interface CategoryFieldRepositoryContact
{
    public function getCustomFieldByObjectType(ObjectTypeEnum $objectTypeEnum);
}
