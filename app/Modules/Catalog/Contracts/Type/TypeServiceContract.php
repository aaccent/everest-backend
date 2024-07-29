<?php

namespace App\Modules\Catalog\Contracts\Type;

use App\Modules\Catalog\Dto\Type\TypeDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;

interface TypeServiceContract
{
    public function getTypeByEnum(ObjectTypeEnum $type): TypeDto;

}
