<?php

namespace App\Modules\Catalog\Contracts;

interface TypeOfLayoutRepositoryContract
{
    public function getTypeOfLayouts(int $newBuildingId): array;

}
