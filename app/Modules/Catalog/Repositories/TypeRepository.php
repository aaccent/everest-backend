<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\Type\TypeRepositoryContract;
use App\Modules\Catalog\Dto\Type\TypeDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Type\Type;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class TypeRepository implements TypeRepositoryContract
{
    public function getByEnumType(ObjectTypeEnum $typeEnum): TypeDto
    {
        $type = Type::query()
            ->where('id', $typeEnum)
            ->first();

        if (is_null($type)) {
            throw new BadRequestException();
        }
        /** @var Type $type */

        return $type->toDto();
    }
}
