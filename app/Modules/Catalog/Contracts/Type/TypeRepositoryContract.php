<?php

namespace App\Modules\Catalog\Contracts\Type;

use App\Modules\Catalog\Dto\TypeDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;

interface TypeRepositoryContract
{
    public function getByEnumType(ObjectTypeEnum $typeEnum): TypeDto;
}
