<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\Type\TypeRepositoryContract;
use App\Modules\Catalog\Dto\TypeDto;
use App\Modules\Catalog\Dto\TypeWithCategoriesDto;
use App\Modules\Catalog\Enums\ObjectTypeEnum;
use App\Modules\Catalog\Models\Type\Type;
use Illuminate\Database\Eloquent\ModelNotFoundException;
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

        return $type->toDto();
    }
}
