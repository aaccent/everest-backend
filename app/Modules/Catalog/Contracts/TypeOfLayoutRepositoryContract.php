<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Models\TypeOfLayout\TypeOfLayout;

interface TypeOfLayoutRepositoryContract
{
    public function getTypeOfLayouts(int $newBuildingId): array;

    public function getByIdImage(int $typeOfLayoutId): ?string;

}
