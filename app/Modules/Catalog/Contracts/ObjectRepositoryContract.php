<?php

namespace App\Modules\Catalog\Contracts;

use App\Modules\Catalog\Dto\ObjectDto;

interface ObjectRepositoryContract
{
    /**
     * @param array<int> $ids
     * @return array<ObjectDto>
     */
    public function getByIds(array $ids): array;

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array;
}
