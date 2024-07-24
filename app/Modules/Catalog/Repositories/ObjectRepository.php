<?php

namespace App\Modules\Catalog\Repositories;

use App\Modules\Catalog\Contracts\ObjectRepositoryContract;
use App\Modules\Catalog\Dto\ObjectDto;
use App\Modules\Catalog\Models\Object\ObjectModel;

class ObjectRepository implements ObjectRepositoryContract
{
    /**
     * @param array<int> $ids
     * @return array<ObjectDto>
     */
    public function getByIds(array $ids): array
    {
        return ObjectModel::query()
            ->whereIn('id', $ids)
            ->get()
            ->map(function (ObjectModel $objectModel) {
                return $objectModel->toDto();
            })
            ->toArray();
    }

    public function getObjectsWithMinPrice(array $objectIds, int $limit = 5): array
    {
        return ObjectModel::query()
            ->whereIn('id', $objectIds)
            ->orderBy('price', 'asc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    /**
     * @return array<ObjectDto>
     */
    public function getNewObjects(): array
    {
        return ObjectModel::query()
            ->where('on_home_page', true)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function (ObjectModel $objectModel) {
                return $objectModel->toDto();
            })
            ->toArray();
    }
}
