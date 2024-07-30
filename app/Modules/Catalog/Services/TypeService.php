<?php

namespace App\Modules\Catalog\Services;

use App\Modules\Catalog\Contracts\Type\TypeRepositoryContract;
use App\Modules\Catalog\Contracts\Type\TypeServiceContract;
use App\Modules\Catalog\Dto\Type\TypeDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;

class TypeService implements TypeServiceContract
{
    public function __construct(
        private TypeRepositoryContract $typeRepository
    )
    {
    }

    public function getTypeByEnum(ObjectTypeEnum $type): TypeDto
    {
        return $this->typeRepository->getByEnumType($type);
    }
}
